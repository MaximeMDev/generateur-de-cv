// SCRIPT POUR L'AFFICHAGE DES INPUT EN DIRECT
const inputs = document.querySelectorAll(".cv-input");
inputs.forEach((input) => {
  input.addEventListener("input", () => {
    const fieldName = input.id.replace("Input", "");
    const previewElement = document.getElementById(`${fieldName}Preview`);
    if (previewElement) {
      previewElement.textContent = input.value;
    }
  });
});

// GESTION DES EXPÉRIENCES
let experiences = [];
const experienceList = document.querySelector(".experienceList");

function renderExperiences() {
  if (!experienceList) return;
  experienceList.innerHTML = "";

  experiences.forEach((exp) => {
    const li = document.createElement("li");
    li.innerHTML = `
        <div>
            <strong>${exp.poste}</strong> chez <em>${exp.entreprise}</em> (${exp.periode})
        </div>
        <button style="border-radius: 5px; margin: 3px;" type="button" onclick="supprimerExp(${exp.id})">Supprimer</button>`;
    experienceList.appendChild(li);
  });
  document.getElementById("experienceData").value = JSON.stringify(experiences);
}

window.supprimerExp = function (id) {
  experiences = experiences.filter((exp) => exp.id !== id);
  renderExperiences();
};

document.querySelector(".addExperience").addEventListener("click", (e) => {
  e.preventDefault();
  const nouvelleExp = {
    id: Date.now(),
    poste: document.getElementById("intituleInput").value,
    entreprise: document.getElementById("entrepriseInput").value,
    periode: document.getElementById("periodeInput").value,
    description: document.getElementById("poste-descriptInput").value,
  };
  if (nouvelleExp.poste === "") return alert("Veuillez compléter l'intitulé");
  experiences.push(nouvelleExp);
  renderExperiences();
  [
    "intituleInput",
    "entrepriseInput",
    "periodeInput",
    "poste-descriptInput",
  ].forEach((id) => (document.getElementById(id).value = ""));
});

// GESTION DES FORMATIONS
let formations = [];

function renderFormations() {
  const formationList = document.querySelector(".formationList");
  if (!formationList) return;
  formationList.innerHTML = "";

  formations.forEach((form) => {
    const li = document.createElement("li");
    li.innerHTML = `
        <div>
            <strong>${form.diplome}</strong> - ${form.etablissement} (${form.annee})
        </div>
        <button style="border-radius: 5px; margin: 3px;" type="button" onclick="supprimerForm(${form.id})">Supprimer</button>`;
    formationList.appendChild(li);
  });
  document.getElementById("formationData").value = JSON.stringify(formations);
}

window.supprimerForm = function (id) {
  formations = formations.filter((f) => f.id !== id);
  renderFormations();
};

document.querySelector(".addFormation").addEventListener("click", (e) => {
  e.preventDefault();
  const nouvelleForm = {
    id: Date.now(),
    diplome: document.getElementById("diplomeInput").value,
    etablissement: document.getElementById("etablissementInput").value,
    annee: document.getElementById("anneeInput").value,
    mention: document.getElementById("mentionInput").value,
  };
  if (nouvelleForm.diplome === "") return alert("Veuillez saisir un diplôme");
  formations.push(nouvelleForm);
  renderFormations();
  ["diplomeInput", "etablissementInput", "anneeInput", "mentionInput"].forEach(
    (id) => (document.getElementById(id).value = ""),
  );
});

// GESTION LOISIRS

let loisirs = [];

function renderLoisirs() {
  const loisirList = document.querySelector(".loisirList");
  if (!loisirList) return;
  loisirList.innerHTML = "";

  loisirs.forEach((l) => {
    const li = document.createElement("li");
    li.innerHTML = `
        <span>${l.nom}</span>
        <button style="border-radius: 5px; margin: 3px;" type="button" onclick="supprimerLoisir(${l.id})">Supprimer</button>
    `;
    loisirList.appendChild(li);
  });

  const loisirDataInput = document.getElementById("loisirData");
  if (loisirDataInput) {
    loisirDataInput.value = JSON.stringify(loisirs);
  }
}

window.supprimerLoisir = function (id) {
  loisirs = loisirs.filter((l) => l.id !== id);
  renderLoisirs();
};

const addLoisirButton = document.querySelector(".addLoisir");
if (addLoisirButton) {
  addLoisirButton.addEventListener("click", (e) => {
    e.preventDefault();
    const input = document.getElementById("loisirInput");

    if (input.value.trim() === "") return alert("Veuillez saisir un loisir");

    const nouveauLoisir = {
      id: Date.now(),
      nom: input.value,
    };

    loisirs.push(nouveauLoisir);
    renderLoisirs();
    input.value = "";
  });
}

// GESTION COMPETENCES

let competences = [];

function renderCompetences() {
  const competenceList = document.querySelector(".competenceList");
  if (!competenceList) return;
  competenceList.innerHTML = "";

  competences.forEach((c) => {
    const li = document.createElement("li");
    li.innerHTML = `
        <span>${c.nom}</span>
        <button style="border-radius: 5px; margin: 3px;" type="button" onclick="supprimerCompetence(${c.id})">Supprimer</button>
    `;
    competenceList.appendChild(li);
  });

  const competenceDataInput = document.getElementById("competenceData");
  if (competenceDataInput) {
    competenceDataInput.value = JSON.stringify(competences);
  }
}

window.supprimerCompetence = function (id) {
  competences = competences.filter((c) => c.id !== id);
  renderCompetences();
};

const addCompetenceButton = document.querySelector(".addCompetence");
if (addCompetenceButton) {
  addCompetenceButton.addEventListener("click", (e) => {
    e.preventDefault();
    const input = document.getElementById("competenceInput");

    if (input.value.trim() === "")
      return alert("Veuillez saisir un compétence");

    const nouvelleCompetence = {
      id: Date.now(),
      nom: input.value,
    };

    competences.push(nouvelleCompetence);
    renderCompetences();
    input.value = "";
  });
}

// GESTION DE LA TAILLE DU RENDU E FORMAT A4

function scaleCV() {
  const preview = document.getElementById("cv-preview");
  const wrapper = document.getElementById("wrapper");

  const currentWidth = preview.offsetWidth;

  const proportionalHeight = currentWidth * 1.4142;

  preview.style.height = proportionalHeight + "px";
  wrapper.style.height = proportionalHeight + "px";
}

window.addEventListener("resize", scaleCV);
window.addEventListener("DOMContentLoaded", scaleCV);

window.addEventListener("resize", scaleCV);
window.addEventListener("DOMContentLoaded", scaleCV);

// GESTION DE LA PHOTO

const photoInput = document.getElementById("photoInput");
const photoPreview = document.getElementById("photoPreview");
const photoBase64Input = document.getElementById("photoBase64");

photoInput.addEventListener("change", function () {
  const file = this.files[0];

  if (file) {
    const reader = new FileReader();

    reader.onload = function (e) {
      const base64Data = e.target.result;

      photoPreview.src = base64Data;
      photoPreview.style.display = "inline-block";

      photoBase64Input.value = base64Data;
    };

    reader.readAsDataURL(file);
  }
});

// SCRIPT CHANGEMENT DE STYLE DU CV

const styleSelect = document.getElementById("styleSelect");
const styleActiveInput = document.getElementById("styleActive");
const wrapper = document.getElementById("wrapper");
const firstCol = document.getElementById("firstCol");
const cvPreviewTable = document.getElementById("cv-preview");

styleSelect.addEventListener("change", (e) => {
  const theme = e.target.value;

  const allThemes = [
    "style-rose",
    "style-rose-col",
    "style-rose-texte",
    "style-sombre",
    "style-sombre-col",
    "style-sombre-texte",
    "style-origine",
    "style-origine-col",
    "style-origine-texte",
  ];

  wrapper.classList.remove(...allThemes);
  firstCol.classList.remove(...allThemes);
  cvPreviewTable.classList.remove(...allThemes);

  if (theme === "0") {
    wrapper.classList.add("style-origine");
    firstCol.classList.add("style-origine-col");
    cvPreviewTable.classList.add("style-origine-texte");
  } else if (theme === "1") {
    wrapper.classList.add("style-rose");
    firstCol.classList.add("style-rose-col");
    cvPreviewTable.classList.add("style-rose-texte");
  } else if (theme === "2") {
    wrapper.classList.add("style-sombre");
    firstCol.classList.add("style-sombre-col");
    cvPreviewTable.classList.add("style-sombre-texte");
  }

  styleActiveInput.value = theme;
});

window.addEventListener("DOMContentLoaded", () => {
  styleSelect.dispatchEvent(new Event("change"));
  scaleCV();
});

// ZOOM

const toggleZoom = document.getElementById("toggleZoom");
const zoomLens = document.getElementById("zoom-lens");
const cvPreview = document.getElementById("cv-preview");

function disableZoom() {
  zoomLens.style.display = "none";
  zoomLens.innerHTML = "";
  wrapper.style.cursor = "default";
}

wrapper.addEventListener("mousemove", (e) => {
  if (!toggleZoom.checked) {
    disableZoom();
    return;
  }

  wrapper.style.cursor = "crosshair";
  zoomLens.style.display = "block";

  const rect = wrapper.getBoundingClientRect();
  const x = e.clientX - rect.left;
  const y = e.clientY - rect.top;

  zoomLens.style.left = x - zoomLens.offsetWidth / 2 + "px";
  zoomLens.style.top = y - zoomLens.offsetHeight / 2 + "px";

  zoomLens.innerHTML = "";
  const clone = cvPreview.cloneNode(true);

  clone.querySelectorAll("[id]").forEach((el) => el.removeAttribute("id"));
  clone.removeAttribute("id");
  clone.style.pointerEvents = "none";

  const zoomLevel = 2;
  clone.style.width = cvPreview.offsetWidth + "px";
  clone.style.position = "absolute";
  clone.style.transform = `scale(${zoomLevel})`;
  clone.style.transformOrigin = "0 0";
  clone.style.left = `-${x * zoomLevel - zoomLens.offsetWidth / 2}px`;
  clone.style.top = `-${y * zoomLevel - zoomLens.offsetHeight / 2}px`;

  zoomLens.appendChild(clone);
});

toggleZoom.addEventListener("change", () => {
  if (!toggleZoom.checked) {
    disableZoom();
  } else {
    wrapper.style.cursor = "crosshair";
  }
});

wrapper.addEventListener("mouseleave", disableZoom);
