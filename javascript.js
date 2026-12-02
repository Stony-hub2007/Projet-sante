
        const doctors = [
            { id: 1, name: "Dr. Marc Kouassi", specialty: "Cardiologue", available: true },
            { id: 2, name: "Dr. Sophie Bamba", specialty: "Gynécologue", available: true },
            { id: 3, name: "Dr. Alain Yao", specialty: "ORL", available: true },
            { id: 4, name: "Dr. Aminata Touré", specialty: "Médecin généraliste", available: true }
        ];

        const doctorsGrid = document.getElementById('doctorsGrid');

        function renderDoctors() {
            if (!doctorsGrid) return;
            doctorsGrid.innerHTML = doctors.map(doc => `
                <div class="doctor-card">
                    <div class="specialty">${doc.specialty}</div>
                    <div class="doctor-name">${doc.name}</div>
                    <span class="badge ${doc.available ? 'available' : 'unavailable'}">
                        ${doc.available ? 'Disponible' : 'Indisponible'}
                    </span>
                    <button 
                        class="btn" 
                        ${!doc.available ? 'disabled' : ''} 
                        onclick="selectDoctor('${doc.name}', '${doc.specialty}')">
                        ${doc.available ? 'Réserver' : 'Non disponible'}
                    </button>
                </div>
            `).join('');
        }

        function selectDoctor(name, specialty) {
            document.getElementById('selectedDoctor').value = name;
            document.getElementById('selectedSpecialty').value = specialty;
            document.getElementById('formTitle').innerText = `Réservation - ${specialty} (${name})`;
            
            const formSection = document.getElementById('bookingFormSection');
            formSection.style.display = 'block';
            formSection.scrollIntoView({ behavior: 'smooth' });

            const today = new Date().toISOString().split('T')[0];
            document.getElementById('dateRDV').setAttribute('min', today);
        }

        renderDoctors();
    