document.addEventListener("DOMContentLoaded", function() {
    const buttons = document.querySelectorAll(".cv-btn");
    const cvContainer = document.getElementById("cv-block-container");
    const badge = document.getElementById("currentModelBadge");
    
    // Charger le modèle 1 par défaut
    loadModel(1);
    
    buttons.forEach(btn => {
        btn.addEventListener("click", function() {
            const model = this.dataset.model;
            const modelName = this.textContent.trim();
            if (badge) badge.textContent = modelName;
            loadModel(model);
        });
    });
    
    function loadModel(model) {
        cvContainer.innerHTML = '<div style="text-align: center; padding: 50px;">Chargement...</div>';
        
        fetch(`/cv/models/model${model}`)
            .then(response => response.text())
            .then(html => {
                cvContainer.innerHTML = html;
                forceA4Format();
            })
            .catch(error => {
                cvContainer.innerHTML = '<div style="text-align: center; padding: 50px; color: red;">Erreur de chargement</div>';
                console.error("Erreur:", error);
            });
    }
    
    // Forcer le format A4 sans marges
    function forceA4Format() {
        const container = document.getElementById("cv-block-container");
        if (!container) return;
        
        container.style.width = "210mm";
        container.style.minHeight = "297mm";
        container.style.margin = "0";
        container.style.padding = "0";
        container.style.backgroundColor = "white";
    }
    
    // Télécharger le PDF - SANS MARGE
    const downloadBtn = document.getElementById("download-cv");
    downloadBtn.addEventListener("click", function() {
        forceA4Format();
        
        setTimeout(() => {
            const opt = {
                margin: [0, 0, 0, 0],  // ← ICI : supprimer la marge
                filename: 'Geode_CV_{{ app.user.lastName }}_{{ app.user.firstName }}.pdf',
                image: { type: 'jpeg', quality: 1 },
                html2canvas: { 
                    scale: 2, 
                    useCORS: true, 
                    letterRendering: true,
                    scrollY: 0,
                    y: 0
                },
                enableLinks: true,
                jsPDF: { 
                    unit: 'mm', 
                    format: [210, 297],
                    orientation: 'portrait' 
                }
            };
            
            html2pdf().set(opt).from(cvContainer).save();
        }, 200);
    });
});