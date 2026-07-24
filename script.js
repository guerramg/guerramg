const modal = document.getElementById('projectModal');
const modalArt = document.getElementById('modalProjectArt');
const modalTitle = document.getElementById('projectModalLabel');
const projects = {
  'project-erp': { cls: 'art-erp', code: 'ERP', text: 'Operação conectada' },
  'project-ai': { cls: 'art-ai', code: 'AI', text: 'Atendimento automatizado' },
  'project-bi': { cls: 'art-bi', code: 'BI', text: 'Decisão orientada por dados' },
};

modal?.addEventListener('show.bs.modal', event => {
  const trigger = event.relatedTarget;
  const project = projects[trigger?.dataset.img] || projects['project-erp'];
  modalTitle.textContent = trigger?.dataset.title || 'Projeto i9';
  modalArt.className = `project-art modal-art ${project.cls}`;
  modalArt.innerHTML = `<span>${project.code}</span><strong>${project.text}</strong>`;
});
