// konsultasi.js - renders questions, handles stepper, validation, and prepares form data
document.addEventListener('DOMContentLoaded', function(){
  // Define questions mapped to preference IDs in DB (kopi_expert.pref)
  const questions = [
    {id:1, text:'Apakah Anda suka rasa kopi yang pahit (strong/bitter)?'},
    {id:2, text:'Apakah Anda menyukai kopi yang manis atau dessert-like?'},
    {id:3, text:'Apakah Anda tertarik dengan kopi yang terasa asam/cerah (fruity acidity)?'},
    {id:4, text:'Apakah Anda tidak suka rasa asam (low-acid)?'},
    {id:5, text:'Apakah Anda suka kopi dengan body / mouthfeel yang penuh (berbodi)?'},
    {id:6, text:'Apakah Anda lebih suka kopi dengan body ringan dan clean taste?'},
    {id:7, text:'Apakah Anda menginginkan kopi terasa kuat (high caffeine / strong extraction)?'},
    {id:8, text:'Apakah Anda menyukai kopi yang ringan / mild?'},
    {id:9, text:'Apakah Anda menyukai kopi dingin atau minuman berbasis es?'},
    {id:10, text:'Apakah Anda lebih suka kopi panas?'},
    {id:11, text:'Apakah Anda suka kopi yang mengandung susu atau creamy texture?'},
    {id:12, text:'Apakah Anda ingin minuman tanpa dairy / non-dairy?'},
    {id:13, text:'Apakah Anda menyukai profil rasa cokelat / caramel?'},
    {id:14, text:'Apakah Anda menyukai profil nutty (kacang)?'},
    {id:15, text:'Apakah Anda menyukai profil fruity (berry, citrus)?'},
    {id:16, text:'Apakah Anda menyukai profil smoky / deep roast?'},
    {id:17, text:'Apakah Anda suka kopi dengan rempah atau spicy notes (jahe, kayu manis)?'},
    {id:18, text:'Apakah Anda suka menggunakan gula aren / gula merah (palm sugar)?'},
    {id:19, text:'Apakah Anda ingin opsi rendah kalori (less sugar / milk alternatives)?'},
    {id:20, text:'Apakah Anda lebih suka straight espresso / shot tanpa tambahan?'},
  ];

  const root = document.getElementById('questionsRoot');
  questions.forEach((q, idx) => {
    const div = document.createElement('div');
    div.className = 'question';
    div.dataset.index = idx;
    div.innerHTML = `
      <div>
        <h6 class="mb-2">${idx+1}. ${q.text}</h6>
        <label class="choice"><input type="radio" name="pref_${q.id}" value="1" required> Ya</label>
        <label class="choice"><input type="radio" name="pref_${q.id}" value="0"> Tidak</label>
      </div>
    `;
    root.appendChild(div);
  });

  // stepper state
  const questionEls = Array.from(document.querySelectorAll('.question'));
  const total = questionEls.length;
  let current = 0;
  const progressBar = document.getElementById('progressBar');
  const info = document.getElementById('questionInfo');
  const nextBtn = document.getElementById('nextBtn');
  const prevBtn = document.getElementById('prevBtn');
  const submitBtn = document.getElementById('submitBtn');
  const form = document.getElementById('konsultasiForm');

  function show(idx){
    questionEls.forEach((el,i)=>{
      el.classList.toggle('active', i===idx);
    });
    info.textContent = `Pertanyaan ke ${idx+1} dari ${total}`;
    progressBar.style.width = `${((idx+1)/total)*100}%`;
    prevBtn.disabled = idx===0;
    nextBtn.classList.toggle('d-none', idx===total-1);
    submitBtn.classList.toggle('d-none', idx!==total-1);
    // ensure first required input constraint is active for current question only
    updateRequired(idx);
  }

  function updateRequired(idx){
    questionEls.forEach((el,i)=>{
      const requiredInputs = el.querySelectorAll('input[required]');
      requiredInputs.forEach(inp => { if(i===idx) inp.required=true; else inp.required=false; });
    });
  }

  // add visual click for choice selection
  root.addEventListener('click', function(e){
    const el = e.target.closest('.choice');
    if(!el) return;
    // toggle selected class inside its parent question
    const parent = el.closest('.question');
    parent.querySelectorAll('.choice').forEach(c=>c.classList.remove('selected'));
    el.classList.add('selected');
    // mark the input checked
    const input = el.querySelector('input');
    if(input) input.checked = true;
  });

  nextBtn.addEventListener('click', function(){
    // validate current question has answer
    const currentEl = questionEls[current];
    const answered = Array.from(currentEl.querySelectorAll('input[type="radio"]')).some(r=>r.checked);
    if(!answered){ alert('Silakan pilih jawaban terlebih dahulu.'); return; }
    if(current < total-1){ current++; show(current); }
  });

  prevBtn.addEventListener('click', function(){
    if(current>0){ current--; show(current); }
  });

  // initial show
  show(0);

  // optional: intercept form submit to prepare compact payload (we keep default POST)
  form.addEventListener('submit', function(){
    // nothing extra needed; server will read pref_XX fields
  });
});