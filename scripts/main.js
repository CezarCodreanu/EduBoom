const showLoginFormButton = document.getElementById('showLoginFormButton');
const loginForm = document.getElementById('loginForm');
const showProfileButton = document.getElementById('showProfileButton');

if (isUserAuthenticated) {
    showLoginFormButton.style.display = 'none';
    showProfileButton.style.display = 'block';
} else {
    showLoginFormButton.style.display = 'block';
    showProfileButton.style.display = 'none';
}

showLoginFormButton.addEventListener('click', function () {
    loginForm.style.display = loginForm.style.display === 'none' ? 'block' : 'none';
});

function toggleLectii() {
    const lectiiLista = document.getElementById('lectiiLista');
        if (!lectiiLista) return;
        const isOpen = lectiiLista.style.display === 'block';
        if (isOpen) {
            lectiiLista.style.opacity = 0;
            lectiiLista.style.transform = 'translateY(-20px)';
            setTimeout(() => { lectiiLista.style.display = 'none'; }, 300);
        } else {
            lectiiLista.style.display = 'block';
            requestAnimationFrame(() => {
                lectiiLista.style.opacity = 1;
                lectiiLista.style.transform = 'translateY(0)';
            });
        }
}

function toggleOptions() {
    const optiuniCont = document.getElementById('consLista');
        if (!optiuniCont) return;
        const isOpen = optiuniCont.style.display === 'block';
        if (isOpen) {
            optiuniCont.style.opacity = 0;
            optiuniCont.style.transform = 'translateY(-20px)';
            setTimeout(() => { optiuniCont.style.display = 'none'; }, 300);
        } else {
            optiuniCont.style.display = 'block';
            requestAnimationFrame(() => {
                optiuniCont.style.opacity = 1;
                optiuniCont.style.transform = 'translateY(0)';
            });
        }
}

function initQuiz(questions) {
    let score = 0;
    const con2 = document.querySelector('.con2');
 
    function handleClick(event) {
        if (!event.target.id.startsWith('next')) return;
 
        const crtNo = parseInt(event.target.id.replace('next', ''));
        const selected = con2.querySelector(`input[name="question${crtNo}"]:checked`);
 
        if (selected && selected.value === questions[crtNo - 1].correctAnswer) {
            score++;
        }
 
        const nextNo = crtNo + 1;
        if (nextNo <= questions.length) {
            con2.innerHTML = genQuestion(questions, nextNo);
        } else {
            con2.removeEventListener('click', handleClick);
            con2.innerHTML = `
                <center><h1>Feedback 📌</h1></center>
                <br>
                <center><p style="font-size:1.5rem;">
                    Scor final: ${score} din ${questions.length}
                </p></center>`;
        }
    }
 
    con2.removeEventListener('click', con2._quizHandler);
    con2._quizHandler = handleClick;
    con2.addEventListener('click', handleClick);
}

function genQuestion(questions, questionNumber) {
    const q = questions[questionNumber - 1];
    return `
        <center><h1>Următoarea întrebare</h1></center>
        <br>
        <form style="padding:10px;">
            <div class="form-group ques">
                <h2 style="display:flex; font-size:1.8rem;">Cerința <p class="buts">${questionNumber}</p></h2>
                <p class="gig">${q.question}</p>
                ${q.options.map(opt => `
                    <label>
                        <input type="radio" name="question${questionNumber}" value="${opt}">
                        ${opt}
                    </label><br>
                `).join('')}
                <button id="next${questionNumber}">
                    ${questionNumber < questions.length ? 'Urm. întrebare' : 'Termină testul'}
                </button>
            </div>
        </form>`;
}