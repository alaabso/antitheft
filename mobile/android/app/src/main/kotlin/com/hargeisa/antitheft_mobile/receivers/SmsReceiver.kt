package com.hargeisa.antitheft_mobile.receivers

import android.content.BroadcastReceiver
import android.content.Context
import android.content.Intent
import android.provider.Telephony
import android.util.Log

class SmsReceiver : BroadcastReceiver() {
    override fun onReceive(context: Context, intent: Intent) {
        if (intent.action == Telephony.Sms.Intents.SMS_RECEIVED_ACTION) {
            val messages = Telephony.Sms.Intents.getMessagesFromIntent(intent)
            
            for (sms in messages) {
                val messageBody = sms.messageBody
                val sender = sms.originatingAddress
                
                Log.d("AntiTheft", "Received SMS from $sender: $messageBody")
                
                if (messageBody.contains("*#LOCK#*") || messageBody.lowercase().contains("xidh")) {
                    // Start Alarm/Lockdown logic here.
                    // If we intercept a valid command, we abort broadcast so it doesn't show in inbox
                    Log.d("AntiTheft", "Lockdown command intercepted!")
                    abortBroadcast()
                    
                    // TODO: Trigger Flutter MethodChannel or start Stolen Activity via Intent
                    triggerLockdown(context)
                }
            }
        }
    }

    private fun triggerLockdown(context: Context) {
        val prefs = context.getSharedPreferences("FlutterSharedPreferences", Context.MODE_PRIVATE)
        prefs.edit().putBoolean("flutter.is_stolen", true).apply()
        
        // Example: Restart into the Flutter stolen screen
        val packageManager = context.packageManager
        val launchIntent = packageManager.getLaunchIntentForPackage(context.packageName)
        launchIntent?.addFlags(Intent.FLAG_ACTIVITY_NEW_TASK or Intent.FLAG_ACTIVITY_CLEAR_TASK)
        if (launchIntent != null) {
            context.startActivity(launchIntent)
        }
    }
}
