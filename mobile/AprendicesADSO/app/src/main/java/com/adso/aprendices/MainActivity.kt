package com.adso.aprendices

import android.app.Activity
import android.os.Bundle
import android.graphics.Color
import android.view.Gravity
import android.view.View
import android.widget.*
import org.json.JSONObject
import java.net.HttpURLConnection
import java.net.URL
import java.util.concurrent.Executors

class MainActivity : Activity() {
    // Emulador Android Studio -> computador anfitrión. Para teléfono físico, usar la IP LAN del computador.
    private val endpoint = "http://10.0.2.2/PLAN_MEJORA_ADSO/backend/api/aprendices.php"
    private val executor = Executors.newSingleThreadExecutor()
    private lateinit var content: LinearLayout
    private lateinit var progress: ProgressBar
    private lateinit var status: TextView
    private lateinit var list: LinearLayout

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        val scroll = ScrollView(this)
        content = LinearLayout(this).apply { orientation = LinearLayout.VERTICAL; setPadding(28, 32, 28, 24); setBackgroundColor(Color.rgb(246,248,252)) }
        scroll.addView(content); setContentView(scroll)
        content.addView(TextView(this).apply { text = "PLAN DE MEJORA ADSO"; textSize = 13f; setTextColor(Color.rgb(23,86,176)) })
        content.addView(TextView(this).apply { text = "Aprendices"; textSize = 30f; setTextColor(Color.rgb(23,43,77)); setPadding(0,6,0,16) })
        content.addView(Button(this).apply { text = "Actualizar información"; setOnClickListener { loadLearners() } })
        progress = ProgressBar(this).apply { visibility = View.GONE; isIndeterminate = true }
        content.addView(progress)
        status = TextView(this).apply { textSize = 15f; setTextColor(Color.DKGRAY); setPadding(0,16,0,8) }; content.addView(status)
        list = LinearLayout(this).apply { orientation = LinearLayout.VERTICAL }; content.addView(list)
        loadLearners()
    }

    private fun loadLearners() {
        progress.visibility = View.VISIBLE; status.text = "Consultando el servidor…"; list.removeAllViews()
        executor.execute {
            try {
                val connection = (URL(endpoint).openConnection() as HttpURLConnection).apply { requestMethod = "GET"; connectTimeout = 8000; readTimeout = 8000; setRequestProperty("Accept", "application/json") }
                val code = connection.responseCode
                val body = (if (code in 200..299) connection.inputStream else connection.errorStream).bufferedReader().use { it.readText() }
                connection.disconnect()
                if (code !in 200..299) throw Exception("El servidor respondió HTTP $code")
                val root = JSONObject(body)
                if (!root.optBoolean("success")) throw Exception(root.optString("error", "Respuesta inválida"))
                val data = root.optJSONArray("data") ?: throw Exception("No se recibió una lista JSON")
                runOnUiThread {
                    progress.visibility = View.GONE
                    if (data.length() == 0) { status.text = "Todavía no hay aprendices registrados."; return@runOnUiThread }
                    status.text = "${data.length()} aprendiz(es) recibidos desde la API"
                    for (i in 0 until data.length()) {
                        val learner = data.getJSONObject(i)
                        val card = TextView(this).apply {
                            text = "${learner.optString("nombre")}\nDocumento: ${learner.optString("documento")}\n${learner.optString("programa")} · ${learner.optString("estado")}"
                            textSize = 16f; setTextColor(Color.rgb(23,43,77)); setPadding(20,18,20,18); gravity = Gravity.CENTER_VERTICAL
                            setBackgroundColor(Color.WHITE)
                        }
                        val params = LinearLayout.LayoutParams(LinearLayout.LayoutParams.MATCH_PARENT, LinearLayout.LayoutParams.WRAP_CONTENT); params.setMargins(0, 8, 0, 4)
                        list.addView(card, params)
                    }
                }
            } catch (e: Exception) { runOnUiThread { progress.visibility = View.GONE; status.text = "No se pudo conectar. Verifica XAMPP, la API y la URL.\n${e.message ?: "Error de conexión"}" } }
        }
    }
    override fun onDestroy() { executor.shutdownNow(); super.onDestroy() }
}
