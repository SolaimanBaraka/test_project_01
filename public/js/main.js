// Event listeners simples
document.addEventListener('DOMContentLoaded', function() {
    
    // Click en botón
    const testBtn = document.getElementById('testBtn');
    if (testBtn) {
        testBtn.addEventListener('click', function() {
            alert('Botón clickeado!');
        });
    }
    
    // Submit de formulario
    const testForm = document.getElementById('testForm');
    if (testForm) {
        testForm.addEventListener('submit', function(e) {
            console.log('Formulario enviado');
        });
    }
    
    // Control de volumen para reproductores de audio
    const audios = document.querySelectorAll('.audio-player');
    audios.forEach(audio => {
        audio.volume = 0.5; // Volumen por defecto al 50%
    });
});
