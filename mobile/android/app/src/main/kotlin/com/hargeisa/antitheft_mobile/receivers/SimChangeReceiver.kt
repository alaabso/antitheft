package com.hargeisa.antitheft_mobile.receivers

import android.content.BroadcastReceiver
import android.content.Context
import android.content.Intent
import android.telephony.SmsManager
import android.telephony.TelephonyManager
import android.util.Log

class SimChangeReceiver : BroadcastReceiver() {
    override fun onReceive(context: Context, intent: Intent) {
        if (intent.action == "android.intent.action.SIM_STATE_CHANGED") {
            val state = intent.getStringExtra("ss")
            Log.d("AntiTheft", "SIM State Changed to: $state")

            if (state == "LOADED") {
                // A new SIM card is fully loaded and ready to send SMS
                // We check if this is a different SIM than before, or we just notify the trusted number
                
                val prefs = context.getSharedPreferences("AntiTheftPrefs", Context.MODE_PRIVATE)
                val trustedNumber = prefs.getString("trusted_number", null)
                
                if (trustedNumber != null) {
                    val telephonyManager = context.getSystemService(Context.TELEPHONY_SERVICE) as TelephonyManager
                    
                    // In a production app, we need to check permissions here before reading phone number
                    val newSimNumber = try {
                        telephonyManager.line1Number ?: "Unknown Number"
                    } catch (e: SecurityException) {
                        "Unknown Number"
                    }
                    
                    val simSerial = try {
                        telephonyManager.simSerialNumber ?: "Unknown Serial"
                    } catch (e: SecurityException) {
                        "Unknown Serial"
                    }

                    val message = "ALERT: SIM Swap Detected! New SIM inserted into your protected device. Phone/Serial: $newSimNumber / $simSerial"
                    
                    sendSilentSms(trustedNumber, message)
                }
            }
        }
    }

    private fun sendSilentSms(phoneNumber: String, message: String) {
        try {
            val smsManager: SmsManager = SmsManager.getDefault()
            smsManager.sendTextMessage(phoneNumber, null, message, null, null)
            Log.d("AntiTheft", "Sent tripwire SMS to $phoneNumber")
        } catch (e: Exception) {
            Log.e("AntiTheft", "Failed to send SMS: ${e.message}")
        }
    }
}
