
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault(); // Empêche le rechargement de la page
            
            const btn = document.getElementById('btnEnvoyer');
            const formData = new FormData(this);
            
            btn.disabled = true;
            btn.textContent = "Envoi en cours...";

            // 1. Enregistrement en base de données (PHP)
            fetch('taitement.php', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if(response.ok) {
                    // 2. Si succès, on lance l'ouverture de WhatsApp
                    const nom = document.getElementById('nom').value;
                    const msg = document.getElementById('message').value;
                    const whatsappUrl = `https://wa.me/2290153979299?text=Nom: ${nom}%0AMessage: ${msg}`;
                    
                    Swal.fire({
                        title: 'Succès !',
                        text: 'Votre message a été enregistré. Ouverture de WhatsApp...',
                        icon: 'success',
                        confirmButtonColor: '#25D366'
                    }).then(() => {
                        window.open(whatsappUrl, '_blank');
                        document.getElementById('contactForm').reset();
                    });
                } else {
                    throw new Error();
                }
            })
            .catch(error => {
                Swal.fire('Erreur', 'Impossible d\'enregistrer le message.', 'error');
            })
            .finally(() => {
                btn.disabled = false;
                btn.textContent = "Envoyer le message";
            });
        });
