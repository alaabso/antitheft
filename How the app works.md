Based on the `context.md` architecture document, here is a detailed breakdown of the app's usage workflow and how the implementation steps play out in practice:

### Phase 1: Setup & Configuration (Implementation Steps)

Before the app can function to its total capacity, it is configured by the owner:
1.  **Installation & Permissions:** The user installs the Flutter application and grants crucial system-level permissions (Device Administrator, SMS interception, Location, Camera, Background Activity).
2.  **Trusted Number Setup:** The user enters a "Trusted Number" (a friend, relative, or secondary device) in the app's dashboard. This number is stored both locally and on the PHP/MySQL backend.
3.  **Content Pre-loading:** The app connects to the PHP backend to download a pre-set deterrent MP3 alarm so it is stored locally on the device (crucial for offline scenarios).

### Phase 2: Autonomous Monitoring (The "Silent" State)
In daily use, the app does essentially nothing visible. It runs a series of highly efficient background listeners:
*   A `BroadcastReceiver` listening for incoming SMS.
*   The `TelephonyManager` monitoring if the SIM card tray has been accessed.
*   The accelerometer watching for specific snatch-and-run G-force patterns.

### Phase 3: The Workflow in Action (Theft Scenarios)

The core mechanics of the app are triggered depending on how the thief interacts with the stolen device.

**Scenario A: Remote Command (SIM Maintained)**
If the phone is stolen but the original SIM is still inside:
1.  The owner uses their connected Trusted Number to send an SMS prompt (e.g., `*#LOCK#*` or `Xidh`) to their stolen phone.
2.  The app silently intercepts this SMS.
3.  It wakes the hardware `LocationManager` to get GPS coordinates (without needing internet).
4.  It silently SMS texts the owner back with those coordinates so the phone can be tracked.

**Scenario B: The SIM Swap (Thief Inserts Their SIM)**
If the thief removes your SIM and inserts a new one (Telesom/Somtel):
1.  The `TelephonyManager` detects the state change (`ACTION_SIM_STATE_CHANGED`).
2.  The app waits for the new network to connect.
3.  **The Tripwire:** It instantly and silently texts the "Trusted Number" using the *thief's new SIM card*. You now have the thief's actual phone number.

**Scenario C: The "Snatch-and-Run"**
If the phone is snatched straight from your hand:
1.  The accelerometer detects the sudden jerk followed by continuous running motion (> 5 seconds).
2.  The phone vibrates aggressively for 5 seconds as a warning.
3.  If you (the owner) do not immediately input a double-tap or pattern override, the trap springs:
    *   The phone locks down.
    *   The pre-downloaded MP3 alarm blares at maximum volume (ignoring silent mode).
    *   The flashlight strobes wildly.
    *   The screen displays a localized social-engineering message: *"Waa la xidhay teleefankan... (This phone is locked... return to [TRUSTED NUMBER] for $5 reward)."*

**Scenario D: The Sneak Thief (Wrong PIN & Offline Mode)**
If the thief steals the device, turns off mobile data, and pulls the SIM out entirely:
1.  **Blocker:** The app utilizes Device Administrator permissions to disable the power menu on the lock screen, preventing the thief from easily turning the phone off.
2.  **The Trap:** If the thief tries guessing the PIN and gets it wrong twice, the front camera silently wakes up and takes their picture.
3.  **The Black Box:** The app starts logging GPS coordinates every 5 minutes into an encrypted local file. It forcefully keeps Wi-Fi active.
4.  **The Sync:** The moment the phone walks past an open Wi-Fi network, it automatically connects, sending the hidden GPS logs and the thief's photograph instantly to your PHP/MySQL backend so it can be viewed by the owner.

### Summary of How the Implementation Ties Together:
The **Flutter App** acts as the front-line hardware soldier—monitoring the physical environment, taking photos, and preventing shutdowns. The **PHP/MySQL Backend** functions as the command center and evidence locker, silently waiting to receive the photo payloads, GPS logs, and managing the trusted number registry.