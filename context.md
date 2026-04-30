# Hargeisa Anti-Theft Mobile Application: Context & Architecture

## 1. Project Overview
This document outlines the architecture, features, and strategic approach for a highly aggressive, offline-capable anti-theft Android application. The application is specifically designed to combat the local theft methodologies prevalent in Hargeisa, Somaliland, where perpetrators immediately disable mobile data and remove the SIM card to prevent tracking.

## 2. Technology Stack
* **Mobile Client:** Flutter (Dart). Chosen for rapid UI development and access to native Android channels (Platform Channels) required for deep hardware interactions.
* **Backend Server:** PHP / MySQL. A robust, proven architecture easily hosted on standard cPanel environments, optimized for handling lightweight API calls, SMS webhooks, and multipart/form-data for photo uploads.

## 3. Core Strategy: Offline Survival
Because mobile data is turned off within seconds of a theft, the app cannot rely on standard HTTP internet protocols for its primary defense.

* **The Silent Listener:** A `BroadcastReceiver` that intercepts SMS messages. If the original SIM is still in the phone, a trusted number can text coded commands (e.g., `*#LOCK#*`, `Xidh`) to trigger immediate local action.
* **Offline GPS Retrieval:** The app wakes up the `LocationManager` to get a hardware GPS fix (which relies on satellites, not cellular data). It then sends these coordinates back via SMS to the trusted number.
* **The Tripwire (SIM Swap Detection):** If the thief replaces the SIM with a new Telesom or Somtel SIM, the `TelephonyManager` detects `ACTION_SIM_STATE_CHANGED`. The app instantly and silently sends an SMS from the *thief's* new number to the owner's trusted number, exposing the thief's identity/number.

## 4. Aggressive Local Defense (The "No-SIM" Scenario)
When the thief removes the SIM card entirely, the app shifts from remote control to autonomous survival mode.

* **Power-Off Prevention:** Utilizing Android's `DevicePolicyManager`, the app disables the on-screen power menu, preventing the thief from easily powering down the device from the lock screen.
* **The System-Level Trap:** The app forcefully keeps Wi-Fi active. If the phone enters an open Wi-Fi network, it temporarily regains internet access to transmit its location and status to the PHP backend.
* **Offline Data Log:** The app silently logs GPS coordinates every 5 minutes to a hidden, encrypted local folder. If the phone ever connects to a network later, it transmits this historical "flight recorder" data to the server.

## 5. Radical Defense Mechanisms

### A. Wrong PIN Lockdown & Capture
* **Trigger:** 2 consecutive incorrect PIN entries on the lock screen.
* **Action:** The device is flagged as "Stolen" internally. The moment the screen is awakened, the front-facing camera silently captures a photograph.
* **Transmission:** The photo payload, along with current GPS coordinates, is POSTed to the PHP/MySQL backend (if network is available) or queued for immediate transmission upon network connection.

### B. Snatch Detection (The Run-and-Grab)
* **Trigger Logic:** The accelerometer detects a massive, sudden G-force spike (the snatch), immediately followed by *continuous, sustained rhythmic oscillation* for more than 5 seconds (running).
* **Cancel Window:** The phone vibrates aggressively for 5 seconds. If the owner does not input a quick override gesture (e.g., double-tap or pattern), the system arms itself.
* **Execution:**
    * Locks down the device.
    * Plays a blaring MP3 alarm at maximum volume using the `STREAM_ALARM` channel (bypassing silent mode). The alarm will be set at the PHP server and the flutter app in the device must pre download it.
    * Activates the camera flashlight in a strobe pattern.
    * Changes the lock screen to a custom, localized deterrent message.

### C. The Localized Deterrent (Social Engineering)
* When locked in Stolen Mode, the screen displays a persistent message designed to offer a financial off-ramp while threatening local authority action:
* **Message:** *"Waa la xidhay teleefankan. Policeka waa loo gudbiyey wajiyadiina iyo codkiina. Teleefankan u celi numberka [TRUSTED NUMBER] oo abaal marin 5 dollar ah qaado."*

### D. Post-Reset Survival
* If the thief attempts a hard wipe via the Android Recovery Menu (which software cannot prevent), the device falls back on Google's Factory Reset Protection (FRP), requiring the original Google Account credentials and rendering the hardware useless for resale.

### PHP/MYSQL Administrator backend
A user trusted number can be updated or entered in the dashboard of anti theft app

