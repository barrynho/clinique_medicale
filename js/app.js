const apiBase = '../backend';

function showAlert(message, type = 'success') {
    const alertDiv = document.getElementById('alertMessage');
    if (!alertDiv) return;
    alertDiv.textContent = message;
    alertDiv.className = 'alert-message ' + type;
    alertDiv.style.display = 'block';
    setTimeout(() => { alertDiv.style.display = 'none'; }, 3000);
}

function fetchJson(url, formData) {
    const options = formData ? { method: 'POST', body: formData } : { method: 'GET' };
    return fetch(url, options).then(response => response.json());
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) modal.style.display = 'none';
}

function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) modal.style.display = 'flex';
}

function loadSelect(url, selectId, key, label, selectedValue = null) {
    const select = document.getElementById(selectId);
    if (!select) return;
    fetchJson(url).then(items => {
        select.innerHTML = '<option value="">Sélectionner</option>';
        items.forEach(item => {
            const option = document.createElement('option');
            option.value = item[key];
            option.textContent = item[label];
            if (selectedValue && String(item[key]) === String(selectedValue)) {
                option.selected = true;
            }
            select.appendChild(option);
        });
    });
}

function initDoctors() {
    loadMedecins();
    const form = document.getElementById('doctorForm');
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const id = document.getElementById('doctorId').value;
            const nom = document.getElementById('nom').value;
            const specialite = document.getElementById('specialite').value;
            const telephone = document.getElementById('telephone').value;
            const formData = new FormData();
            formData.append('nom', nom);
            formData.append('specialite', specialite);
            formData.append('telephone', telephone);
            let url = apiBase + '/medecins/add.php';
            if (id) {
                url = apiBase + '/medecins/update.php';
                formData.append('id', id);
            }
            fetchJson(url, formData).then(data => {
                showAlert(data.message, data.success ? 'success' : 'error');
                if (data.success) {
                    closeModal('doctorModal');
                    form.reset();
                    loadMedecins();
                }
            });
        });
    }
}

function loadMedecins() {
    const table = document.getElementById('doctorTable');
    if (!table) return;
    fetchJson(apiBase + '/medecins/get.php').then(data => {
        table.innerHTML = data.map(medecin => `
            <tr>
                <td>${medecin.id}</td>
                <td>${medecin.nom}</td>
                <td>${medecin.specialite}</td>
                <td>${medecin.telephone}</td>
                <td>
                    <button class="edit-btn" onclick="editMedecin(${medecin.id}, '${encodeURIComponent(medecin.nom)}', '${encodeURIComponent(medecin.specialite)}', '${encodeURIComponent(medecin.telephone)}')">Modifier</button>
                    <button class="delete-btn" onclick="deleteMedecin(${medecin.id})">Supprimer</button>
                </td>
            </tr>
        `).join('');
    });
}

function editMedecin(id, nom, specialite, telephone) {
    document.getElementById('doctorId').value = id;
    document.getElementById('nom').value = decodeURIComponent(nom);
    document.getElementById('specialite').value = decodeURIComponent(specialite);
    document.getElementById('telephone').value = decodeURIComponent(telephone);
    document.getElementById('modalTitle').textContent = 'Modifier médecin';
    openModal('doctorModal');
}

function deleteMedecin(id) {
    if (!confirm('Supprimer ce médecin ?')) return;
    const formData = new FormData();
    formData.append('id', id);
    fetchJson(apiBase + '/medecins/delete.php', formData).then(data => {
        showAlert(data.message, data.success ? 'success' : 'error');
        if (data.success) loadMedecins();
    });
}

function initPatients() {
    loadPatients();
    const form = document.getElementById('patientForm');
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const id = document.getElementById('patientId').value;
            const nom = document.getElementById('patientNom').value;
            const prenom = document.getElementById('patientPrenom').value;
            const email = document.getElementById('patientEmail').value;
            const telephone = document.getElementById('patientTelephone').value;
            const formData = new FormData();
            formData.append('nom', nom);
            formData.append('prenom', prenom);
            formData.append('email', email);
            formData.append('telephone', telephone);
            let url = apiBase + '/patients/add.php';
            if (id) {
                url = apiBase + '/patients/update.php';
                formData.append('id', id);
            }
            fetchJson(url, formData).then(data => {
                showAlert(data.message, data.success ? 'success' : 'error');
                if (data.success) {
                    closeModal('patientModal');
                    form.reset();
                    loadPatients();
                }
            });
        });
    }
}

function loadPatients() {
    const table = document.getElementById('patientTable');
    if (!table) return;
    fetchJson(apiBase + '/patients/get.php').then(data => {
        table.innerHTML = data.map(patient => `
            <tr>
                <td>${patient.id}</td>
                <td>${patient.nom}</td>
                <td>${patient.prenom}</td>
                <td>${patient.email}</td>
                <td>${patient.telephone}</td>
                <td>
                    <button class="edit-btn" onclick="editPatient(${patient.id}, '${encodeURIComponent(patient.nom)}', '${encodeURIComponent(patient.prenom)}', '${encodeURIComponent(patient.email)}', '${encodeURIComponent(patient.telephone)}')">Modifier</button>
                    <button class="delete-btn" onclick="deletePatient(${patient.id})">Supprimer</button>
                </td>
            </tr>
        `).join('');
    });
}

function editPatient(id, nom, prenom, email, telephone) {
    document.getElementById('patientId').value = id;
    document.getElementById('patientNom').value = decodeURIComponent(nom);
    document.getElementById('patientPrenom').value = decodeURIComponent(prenom);
    document.getElementById('patientEmail').value = decodeURIComponent(email);
    document.getElementById('patientTelephone').value = decodeURIComponent(telephone);
    document.getElementById('patientModalTitle').textContent = 'Modifier patient';
    openModal('patientModal');
}

function deletePatient(id) {
    if (!confirm('Supprimer ce patient ?')) return;
    const formData = new FormData();
    formData.append('id', id);
    fetchJson(apiBase + '/patients/delete.php', formData).then(data => {
        showAlert(data.message, data.success ? 'success' : 'error');
        if (data.success) loadPatients();
    });
}

function initRendezvous() {
    loadRendezvous();
    loadSelect(apiBase + '/patients/get.php', 'patientSelect', 'id', 'nom');
    loadSelect(apiBase + '/medecins/get.php', 'medecinSelect', 'id', 'nom');
    const form = document.getElementById('rdvForm');
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const id = document.getElementById('rdvId').value;
            const patientId = document.getElementById('patientSelect').value;
            const medecinId = document.getElementById('medecinSelect').value;
            const date = document.getElementById('rdvDate').value;
            const time = document.getElementById('rdvTime').value;
            const motif = document.getElementById('motif').value;
            const formData = new FormData();
            formData.append('patient_id', patientId);
            formData.append('medecin_id', medecinId);
            formData.append('date', date);
            formData.append('time', time);
            formData.append('motif', motif);
            let url = apiBase + '/rendezvous/add.php';
            if (id) {
                url = apiBase + '/rendezvous/update.php';
                formData.append('id', id);
            }
            fetchJson(url, formData).then(data => {
                showAlert(data.message, data.success ? 'success' : 'error');
                if (data.success) {
                    closeModal('rdvModal');
                    form.reset();
                    loadRendezvous();
                }
            });
        });
    }
}

function loadRendezvous() {
    const table = document.getElementById('rdvTable');
    if (!table) return;
    fetchJson(apiBase + '/rendezvous/get.php').then(data => {
        table.innerHTML = data.map(rdv => {
            const dateTime = new Date(rdv.date_rendezvous);
            const date = dateTime.toLocaleDateString('fr-FR');
            const time = dateTime.toLocaleTimeString('fr-FR', {hour:'2-digit', minute:'2-digit'});
            return `
                <tr>
                    <td>${rdv.patient}</td>
                    <td>${rdv.medecin}</td>
                    <td>${date}</td>
                    <td>${time}</td>
                    <td>${rdv.motif || ''}</td>
                    <td>
                        <button class="edit-btn" onclick="editRdv(${rdv.id}, ${rdv.patient_id}, ${rdv.medecin_id}, '${dateTime.toISOString().slice(0,10)}', '${time}', '${encodeURIComponent(rdv.motif || '')}')">Modifier</button>
                        <button class="delete-btn" onclick="deleteRdv(${rdv.id})">Supprimer</button>
                    </td>
                </tr>
            `;
        }).join('');
    });
}

function editRdv(id, patientId, medecinId, date, time, motif) {
    document.getElementById('rdvId').value = id;
    document.getElementById('patientSelect').value = patientId;
    document.getElementById('medecinSelect').value = medecinId;
    document.getElementById('rdvDate').value = date;
    document.getElementById('rdvTime').value = time;
    document.getElementById('motif').value = decodeURIComponent(motif);
    document.getElementById('rdvModalTitle').textContent = 'Modifier rendez-vous';
    openModal('rdvModal');
}

function deleteRdv(id) {
    if (!confirm('Supprimer ce rendez-vous ?')) return;
    const formData = new FormData();
    formData.append('id', id);
    fetchJson(apiBase + '/rendezvous/delete.php', formData).then(data => {
        showAlert(data.message, data.success ? 'success' : 'error');
        if (data.success) loadRendezvous();
    });
}

function initConsultations() {
    loadConsultations();
    loadSelect(apiBase + '/rendezvous/get.php', 'rendezvousSelect', 'id', 'patient', null);
    const form = document.getElementById('consultForm');
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const id = document.getElementById('consultId').value;
            const rendezvousId = document.getElementById('rendezvousSelect').value;
            const diagnostic = document.getElementById('diagnostic').value;
            const formData = new FormData();
            formData.append('rendezvous_id', rendezvousId);
            formData.append('diagnostic', diagnostic);
            let url = apiBase + '/consultations/add.php';
            if (id) {
                url = apiBase + '/consultations/update.php';
                formData.append('id', id);
            }
            fetchJson(url, formData).then(data => {
                showAlert(data.message, data.success ? 'success' : 'error');
                if (data.success) {
                    closeModal('consultModal');
                    form.reset();
                    loadConsultations();
                }
            });
        });
    }
}

function loadConsultations() {
    const table = document.getElementById('consultTable');
    if (!table) return;
    fetchJson(apiBase + '/consultations/get.php').then(data => {
        table.innerHTML = data.map(item => {
            const dateTime = new Date(item.date_rendezvous);
            const date = dateTime.toLocaleDateString('fr-FR');
            const time = dateTime.toLocaleTimeString('fr-FR', {hour:'2-digit', minute:'2-digit'});
            return `
                <tr>
                    <td>${item.patient}</td>
                    <td>${item.medecin}</td>
                    <td>${date} ${time}</td>
                    <td>${item.diagnostic}</td>
                    <td>
                        <button class="edit-btn" onclick="editConsult(${item.id}, ${item.rendezvous_id}, '${encodeURIComponent(item.diagnostic)}')">Modifier</button>
                        <button class="delete-btn" onclick="deleteConsult(${item.id})">Supprimer</button>
                    </td>
                </tr>
            `;
        }).join('');
    });
}

function editConsult(id, rendezvousId, diagnostic) {
    document.getElementById('consultId').value = id;
    document.getElementById('rendezvousSelect').value = rendezvousId;
    document.getElementById('diagnostic').value = decodeURIComponent(diagnostic);
    document.getElementById('consultModalTitle').textContent = 'Modifier consultation';
    openModal('consultModal');
}

function deleteConsult(id) {
    if (!confirm('Supprimer cette consultation ?')) return;
    const formData = new FormData();
    formData.append('id', id);
    fetchJson(apiBase + '/consultations/delete.php', formData).then(data => {
        showAlert(data.message, data.success ? 'success' : 'error');
        if (data.success) loadConsultations();
    });
}

function initMedicaments() {
    loadMedicaments();
    const form = document.getElementById('medicamentForm');
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const id = document.getElementById('medicamentId').value;
            const nom = document.getElementById('medicamentNom').value;
            const dosage = document.getElementById('medicamentDosage').value;
            const prix = document.getElementById('medicamentPrix').value;
            const formData = new FormData();
            formData.append('nom', nom);
            formData.append('dosage', dosage);
            formData.append('prix', prix);
            let url = apiBase + '/medicaments/add.php';
            if (id) {
                url = apiBase + '/medicaments/update.php';
                formData.append('id', id);
            }
            fetchJson(url, formData).then(data => {
                showAlert(data.message, data.success ? 'success' : 'error');
                if (data.success) {
                    closeModal('medicamentModal');
                    form.reset();
                    loadMedicaments();
                }
            });
        });
    }
}

function loadMedicaments() {
    const table = document.getElementById('medicamentTable');
    if (!table) return;
    fetchJson(apiBase + '/medicaments/get.php').then(data => {
        table.innerHTML = data.map(item => `
            <tr>
                <td>${item.id}</td>
                <td>${item.nom}</td>
                <td>${item.dosage}</td>
                <td>${item.prix}</td>
                <td>
                    <button class="edit-btn" onclick="editMedicament(${item.id}, '${encodeURIComponent(item.nom)}', '${encodeURIComponent(item.dosage)}', '${encodeURIComponent(item.prix)}')">Modifier</button>
                    <button class="delete-btn" onclick="deleteMedicament(${item.id})">Supprimer</button>
                </td>
            </tr>
        `).join('');
    });
}

function editMedicament(id, nom, dosage, prix) {
    document.getElementById('medicamentId').value = id;
    document.getElementById('medicamentNom').value = decodeURIComponent(nom);
    document.getElementById('medicamentDosage').value = decodeURIComponent(dosage);
    document.getElementById('medicamentPrix').value = decodeURIComponent(prix);
    document.getElementById('medicamentModalTitle').textContent = 'Modifier médicament';
    openModal('medicamentModal');
}

function deleteMedicament(id) {
    if (!confirm('Supprimer ce médicament ?')) return;
    const formData = new FormData();
    formData.append('id', id);
    fetchJson(apiBase + '/medicaments/delete.php', formData).then(data => {
        showAlert(data.message, data.success ? 'success' : 'error');
        if (data.success) loadMedicaments();
    });
}

function initPrescriptions() {
    loadPrescriptions();
    loadSelect(apiBase + '/consultations/get.php', 'consultationSelect', 'id', 'patient');
    loadSelect(apiBase + '/medicaments/get.php', 'medicamentSelect', 'id', 'nom');
    const form = document.getElementById('prescriptionForm');
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const id = document.getElementById('prescriptionId').value;
            const consultationId = document.getElementById('consultationSelect').value;
            const medicamentId = document.getElementById('medicamentSelect').value;
            const dosage = document.getElementById('prescriptionDosage').value;
            const duree = document.getElementById('prescriptionDuree').value;
            const formData = new FormData();
            formData.append('consultation_id', consultationId);
            formData.append('medicament_id', medicamentId);
            formData.append('dosage', dosage);
            formData.append('duree', duree);
            let url = apiBase + '/prescriptions/add.php';
            if (id) {
                url = apiBase + '/prescriptions/update.php';
                formData.append('id', id);
            }
            fetchJson(url, formData).then(data => {
                showAlert(data.message, data.success ? 'success' : 'error');
                if (data.success) {
                    closeModal('prescriptionModal');
                    form.reset();
                    loadPrescriptions();
                }
            });
        });
    }
}

function loadPrescriptions() {
    const table = document.getElementById('prescriptionTable');
    if (!table) return;
    fetchJson(apiBase + '/prescriptions/get.php').then(data => {
        table.innerHTML = data.map(item => `
            <tr>
                <td>${item.id}</td>
                <td>${item.medicament}</td>
                <td>${item.dosage}</td>
                <td>${item.duree}</td>
                <td>
                    <button class="edit-btn" onclick="editPrescription(${item.id}, ${item.consultation_id}, ${item.medicament_id}, '${encodeURIComponent(item.dosage)}', '${encodeURIComponent(item.duree)}')">Modifier</button>
                    <button class="delete-btn" onclick="deletePrescription(${item.id})">Supprimer</button>
                </td>
            </tr>
        `).join('');
    });
}

function editPrescription(id, consultationId, medicamentId, dosage, duree) {
    document.getElementById('prescriptionId').value = id;
    document.getElementById('consultationSelect').value = consultationId;
    document.getElementById('medicamentSelect').value = medicamentId;
    document.getElementById('prescriptionDosage').value = decodeURIComponent(dosage);
    document.getElementById('prescriptionDuree').value = decodeURIComponent(duree);
    document.getElementById('prescriptionModalTitle').textContent = 'Modifier prescription';
    openModal('prescriptionModal');
}

function deletePrescription(id) {
    if (!confirm('Supprimer cette prescription ?')) return;
    const formData = new FormData();
    formData.append('id', id);
    fetchJson(apiBase + '/prescriptions/delete.php', formData).then(data => {
        showAlert(data.message, data.success ? 'success' : 'error');
        if (data.success) loadPrescriptions();
    });
}

function initPage() {
    if (document.getElementById('doctorTable')) initDoctors();
    if (document.getElementById('patientTable')) initPatients();
    if (document.getElementById('rdvTable')) initRendezvous();
    if (document.getElementById('consultTable')) initConsultations();
    if (document.getElementById('medicamentTable')) initMedicaments();
    if (document.getElementById('prescriptionTable')) initPrescriptions();
}

window.addEventListener('DOMContentLoaded', initPage);

window.addEventListener('click', function (event) {
    ['doctorModal', 'patientModal', 'rdvModal', 'consultModal', 'medicamentModal', 'prescriptionModal'].forEach(modalId => {
        const modal = document.getElementById(modalId);
        if (modal && event.target === modal) {
            modal.style.display = 'none';
        }
    });
});
