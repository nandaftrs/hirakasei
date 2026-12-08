document.addEventListener('DOMContentLoaded', function () {
    const type = document.getElementById('question_type');
    const mode = document.getElementById('drag_drop_mode');
    const modeContainer = document.getElementById('question_mode_container');
    const options = document.getElementById('options_container');
    const ordering = document.getElementById('ordering_container');
    const orderingInput = document.getElementById('ordering_text');
    const correct = document.getElementById('correct_answer_container');
    const answerSelect = document.getElementById('correct_answer');
    const labels = Array.from(document.querySelectorAll('.opt-label'));
    const inputs = Array.from(document.querySelectorAll('.opt-input'));
    if (!type || !mode || !modeContainer || !options || !ordering || !correct) return;

    function updateForm() {
        const isDrag = type.value === 'drag_drop';
        const isOrdering = isDrag && mode.value === 'ordering';
        const isMatching = isDrag && !isOrdering;
        modeContainer.classList.toggle('hidden', !isDrag);
        ordering.classList.toggle('hidden', !isOrdering);
        options.classList.toggle('hidden', isOrdering);
        correct.classList.toggle('hidden', isDrag);
        if (orderingInput) orderingInput.required = isOrdering;
        if (answerSelect) answerSelect.required = !isDrag;
        const nameLabels = isMatching ?
            ['Pasangan 1 (Kiri|Kanan)', 'Pasangan 2 (Kiri|Kanan)', 'Pasangan 3 (opsional)', 'Pasangan 4 (opsional)'] :
            ['Opsi A', 'Opsi B', 'Opsi C', 'Opsi D'];
        inputs.forEach((input, i) => {
            if (labels[i]) labels[i].textContent = nameLabels[i];
            input.required = !isOrdering && (isMatching ? i < 2 : true);
            input.placeholder = isMatching ? 'Contoh: わたし|Saya' : '';
        });
    }
    type.addEventListener('change', updateForm);
    mode.addEventListener('change', updateForm);
    updateForm();
});
