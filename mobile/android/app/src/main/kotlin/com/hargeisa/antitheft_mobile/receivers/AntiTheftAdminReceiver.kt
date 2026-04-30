package com.hargeisa.antitheft_mobile.receivers

import android.app.admin.DeviceAdminReceiver
import android.content.Context
import android.content.Intent
import android.util.Log

class AntiTheftAdminReceiver : DeviceAdminReceiver() {
    override fun onEnabled(context: Context, intent: Intent) {
        super.onEnabled(context, intent)
        Log.d("AntiTheft", "Device Administrator Enabled")
    }

    override fun onDisabled(context: Context, intent: Intent) {
        super.onDisabled(context, intent)
        Log.d("AntiTheft", "Device Administrator Disabled")
        // If the user somehow disabled it, we might want to alert the backend
    }

    override fun onDisableRequested(context: Context, intent: Intent): CharSequence? {
        return "Warning: Disabling this will allow thieves to easily turn off your device and render it untrackable."
    }
}
