<?php
/**
 * Conexion_Supabase.php
 * Proporciona una conexión PDO a la base de datos PostgreSQL de Supabase.
 */

// Intentar cargar la configuración real, si no existe, no hacer nada (para evitar errores en local sin Supabase)
$config_file = __DIR__ . "/Datos_ConexionSupabase.php";

if (file_exists($config_file)) {
   require_once($config_file);

   try {
      $dsn = "pgsql:host=$supa_host;port=$supa_port;dbname=$supa_db";
      $pdo_supa = new PDO($dsn, $supa_user, $supa_pass, [
         PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
      ]);
      // echo "Conexión exitosa a Supabase";
   } catch (PDOException $e) {
      // En producción, silenciar el error o registrarlo en logs
      error_log("Error de conexión a Supabase: " . $e->getMessage());
      $pdo_supa = null;
   }
} else {
   $pdo_supa = null;
}

/**
 * Función auxiliar para realizar peticiones REST a Supabase si no se desea usar PDO/Direct SQL
 */
function querySupabaseRest($table, $method = 'GET', $data = null)
{
   global $supa_url, $supa_key;

   if (empty($supa_url) || empty($supa_key))
      return null;

   $url = $supa_url . "/rest/v1/" . $table;
   $ch = curl_init($url);

   $headers = [
      "apikey: $supa_key",
      "Authorization: Bearer $supa_key",
      "Content-Type: application/json",
      "Prefer: return=representation"
   ];

   curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
   curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

   if ($method == 'POST') {
      curl_setopt($ch, CURLOPT_POST, true);
      curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
   }

   $response = curl_exec($ch);
   $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
   curl_close($ch);

   return [
      'status' => $status,
      'data' => json_decode($response, true)
   ];
}
?>