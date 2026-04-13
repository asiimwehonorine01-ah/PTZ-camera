<?php require 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>IoT PTZ Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .stream-container { background: #000; border-radius: 8px; overflow: hidden; min-height: 400px; }
        .ptz-btn { width: 60px; height: 60px; margin: 5px; border-radius: 50%; }
        .control-panel { background: #f8f9fa; padding: 20px; border-radius: 8px; }
    </style>
</head>
<body class="bg-dark text-white p-4">
    <div class="container">
        <h2 class="mb-4"><i class="fa-solid fa-camera-rotate me-2"></i> PTZ Camera System</h2>
        
        <div class="row">
            <div class="col-md-8">
                <div class="stream-container d-flex align-items-center justify-content-center">
                    <img src="<?php echo STREAM_URL; ?>" class="img-fluid" onerror="this.src='https://placehold.co/640x480?text=Stream+Offline'">
                </div>
            </div>

            <div class="col-md-4">
                <div class="control-panel text-dark shadow">
                    <h5 class="text-center mb-4">Movement Control</h5>
                    <div class="d-flex flex-column align-items-center">
                        <button class="btn btn-primary ptz-btn" onclick="move('up')"><i class="fa-solid fa-chevron-up"></i></button>
                        <div class="d-flex">
                            <button class="btn btn-primary ptz-btn" onclick="move('left')"><i class="fa-solid fa-chevron-left"></i></button>
                            <button class="btn btn-danger ptz-btn" onclick="move('stop')"><i class="fa-solid fa-stop"></i></button>
                            <button class="btn btn-primary ptz-btn" onclick="move('right')"><i class="fa-solid fa-chevron-right"></i></button>
                        </div>
                        <button class="btn btn-primary ptz-btn" onclick="move('down')"><i class="fa-solid fa-chevron-down"></i></button>
                    </div>

                    <hr>
                    <h5 class="text-center">Recording</h5>
                    <button class="btn btn-outline-danger w-100 py-2 mb-2" id="recBtn">
                        <i class="fa-solid fa-circle me-2"></i> Start Recording
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
    function move(direction) {
        fetch('control.php?dir=' + direction)
        .then(response => response.json())
        .then(data => console.log('Moved:', data))
        .catch(err => console.error('Control error:', err));
    }
    </script>
</body>
</html>