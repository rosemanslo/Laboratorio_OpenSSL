<?php
namespace App;

// Hacemos que herede el autoloader de Composer configurado en la raíz
require_once __DIR__ . '/../vendor/autoload.php';

$error = "";
$ivHex = "";
$textoCifrado = "";
$textoDescifrado = "";

$mensajeOriginal = $_POST['mensaje'] ?? "";
$claveUsuario = $_POST['clave'] ?? "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Validar que los campos obligatorios no estén vacíos [cite: 163]
    if (empty($mensajeOriginal) || empty($claveUsuario)) {
        $error = "Error: Todos los campos son obligatorios.";
    } else {
        try {
            // 2. Normalizar la clave a exactamente 16 caracteres para AES-128 [cite: 163]
            $claveNormalizada = str_pad(substr($claveUsuario, 0, 16), 16, "\0");

            $metodoCifrado = "AES-128-CBC";

            // 3. Generar un Vector de Inicialización (IV) dinámico y seguro [cite: 165]
            $longitudIv = openssl_cipher_iv_length($metodoCifrado);
            $iv = openssl_random_pseudo_bytes($longitudIv);

            // 4. Bloque Criptográfico: Cifrar el mensaje [cite: 165]
            $textoCifrado = openssl_encrypt($mensajeOriginal, $metodoCifrado, $claveNormalizada, 0, $iv);

            // 5. Bloque Criptográfico: Descifrar inmediatamente en el mismo hilo [cite: 165]
            $textoDescifrado = openssl_decrypt($textoCifrado, $metodoCifrado, $claveNormalizada, 0, $iv);

            // 6. Transformar el IV a formato hexadecimal para su despliegue visual [cite: 168]
            $ivHex = bin2hex($iv);

        } catch (\Exception $e) {
            $error = "Ocurrió un error en el proceso criptográfico: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cifrado Simétrico - UTP</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="container escaner-page">
        <h1>Cifrado Simétrico Interactivo (OpenSSL)</h1>
        
        <form method="POST" action="encriptacion.php">
            <div style="text-align: left; margin-bottom: 10px;">
                <label><strong>Mensaje en Claro:</strong></label>
                <textarea name="mensaje" rows="4" style="width: 95%; padding: 10px; margin-top: 5px; border-radius: 8px; border: 1px solid #ddd; font-size: 15px;" placeholder="Escribe el mensaje secreto que deseas proteger..."><?php echo htmlspecialchars($mensajeOriginal); ?></textarea>
            </div>

            <div style="text-align: left; margin-bottom: 15px;">
                <label><strong>Clave Secreta Compartida:</strong></label>
                <input type="text" name="clave" placeholder="Ej. miClaveSegura123" value="<?php echo htmlspecialchars($claveUsuario); ?>" style="width: 95%;">
            </div>

            <button type="submit" style="width: 100%;">Cifrar y Descifrar Mensaje</button>
        </form>

        <?php if (!empty($error)): ?>
            <div class="resultado error-box">
                <p><?php echo $error; ?></p>
            </div>
        <?php endif; ?>

        <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($error)): ?>
            <div class="resultado" style="text-align: left; margin-top: 20px;">
                <h2>Resultados del Procesamiento Seguro:</h2>
                <p><strong>1. Vector de Inicialización (IV Hex):</strong> <br><code style="word-break: break-all; color: #1b5e20;"><?php echo $ivHex; ?></code></p>
                <p><strong>2. Texto Cifrado (Base64):</strong> <br><code style="word-break: break-all; color: #1b5e20;"><?php echo $textoCifrado; ?></code></p>
                <p><strong>3. Resultado Final del Descifrado:</strong> <br><span style="color: #2e7d32; font-weight: bold;"><?php echo htmlspecialchars($textoDescifrado); ?></span></p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>