// CalmSpace.app - interaksi timer, pernapasan, suara, dan self-care
const $ = (s) => document.querySelector(s);
const $$ = (s) => document.querySelectorAll(s);
function toast(message){ const el=$('#toastMessage'); if(!el)return; el.textContent=message; el.classList.add('show'); setTimeout(()=>el.classList.remove('show'),2600); }

// Pomodoro timer
let mode='focus', remaining=1500, timer=null, startedAt=null;
const display=$('#timerDisplay');
function renderTimer(){ if(display) display.textContent=String(Math.floor(remaining/60)).padStart(2,'0')+':'+String(remaining%60).padStart(2,'0'); }
function setMode(next){ mode=next; remaining=mode==='focus'?1500:300; clearInterval(timer);timer=null;startedAt=null;renderTimer(); if($('#timerStatus'))$('#timerStatus').textContent=mode==='focus'?'🧠 WAKTU FOKUS SIAP':'☕ WAKTU ISTIRAHAT SIAP'; if($('#startTimer'))$('#startTimer').textContent=mode==='focus'?'▶ Mulai Sesi Fokus':'▶ Mulai Istirahat';}
$$('[data-mode]').forEach(b=>b.addEventListener('click',()=>{ $$('[data-mode]').forEach(x=>x.classList.remove('selected'));b.classList.add('selected');setMode(b.dataset.mode); }));
function saveSession(type,duration){fetch('api/save_session.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({type,duration})}).catch(()=>{});}
if($('#startTimer')) $('#startTimer').addEventListener('click',()=>{
 if(timer){clearInterval(timer);timer=null;$('#startTimer').textContent='▶ Lanjutkan';return;}
 startedAt=Date.now();$('#startTimer').textContent='Ⅱ Jeda';$('#timerStatus').textContent='WAKTU '+(mode==='focus'?'FOKUS':'ISTIRAHAT')+' BERJALAN';
 timer=setInterval(()=>{remaining--;renderTimer();if(remaining<=0){clearInterval(timer);timer=null;$('#startTimer').textContent='▶ Mulai';$('#timerStatus').textContent='SESI SELESAI';saveSession(mode,mode==='focus'?25:5);toast('Sesi selesai. Beri dirimu jeda sejenak!');}},1000);
});
if($('#resetTimer'))$('#resetTimer').addEventListener('click',()=>setMode(mode));
if($('#finishTimer'))$('#finishTimer').addEventListener('click',()=>{clearInterval(timer);timer=null;saveSession(mode,mode==='focus'?25:5);setMode(mode);toast('Sesi berhasil dicatat sebagai simulasi selesai.');});

// 4-7-8 breathing guide
let breathTimer=null, breathStep=0, breathCycle=0;
const steps=[['TARIK NAPAS',4],['TAHAN',7],['HEMBUSKAN',8]];
function breathTick(){const [label,seconds]=steps[breathStep];let left=seconds;const instruction=$('#breathInstruction');const circle=$('#breathCircle');if(instruction)instruction.textContent=label+' · '+left+' detik';if(circle){circle.textContent=label;circle.classList.toggle('inhale',breathStep===0);circle.classList.toggle('hold',breathStep===1);circle.classList.toggle('exhale',breathStep===2);}
 const interval=setInterval(()=>{left--;if(instruction)instruction.textContent=label+' · '+left+' detik';if(left<=0){clearInterval(interval);breathStep=(breathStep+1)%3;if(breathStep===0){breathCycle++;if(breathCycle>=3){clearInterval(breathTimer);breathTimer=null;if(circle)circle.textContent='SELESAI';if(instruction)instruction.textContent='Latihan selesai. Kembali bernapas dengan nyaman.';saveSession('breathing',1);return;}}breathTick();}},1000);breathTimer=interval;}
function startBreathing(){if(breathTimer){clearInterval(breathTimer);breathTimer=null;}breathStep=0;breathCycle=0;breathTick();}
if($('#breathStart'))$('#breathStart').addEventListener('click',startBreathing);
if($('#breathCircle'))$('#breathCircle').addEventListener('click',startBreathing);

// Synthetic audio using Web Audio API
let audioCtx=null, oscillator=null, gain=null, noiseSource=null, activeSound=null;
function stopSound(){if(oscillator){try{oscillator.stop()}catch(e){}oscillator=null;}if(noiseSource){try{noiseSource.stop()}catch(e){}noiseSource=null;}if(gain){gain.disconnect();gain=null;}activeSound=null;$$('.sound-btn').forEach(b=>b.textContent='Putar');}
async function playSound(kind,button){if(activeSound===kind){stopSound();return;}stopSound();audioCtx=audioCtx||new (window.AudioContext||window.webkitAudioContext)();await audioCtx.resume();gain=audioCtx.createGain();gain.gain.value=(($('#volume')?.value||50)/100)*0.12;gain.connect(audioCtx.destination);activeSound=kind;
 if(kind==='tone'){oscillator=audioCtx.createOscillator();oscillator.type='sine';oscillator.frequency.value=220;oscillator.connect(gain);oscillator.start();}
 else {const size=2*audioCtx.sampleRate;const buffer=audioCtx.createBuffer(1,size,audioCtx.sampleRate);const data=buffer.getChannelData(0);for(let i=0;i<size;i++)data[i]=(Math.random()*2-1)*(kind==='rain'?0.18:0.08);noiseSource=audioCtx.createBufferSource();noiseSource.buffer=buffer;noiseSource.loop=true;const filter=audioCtx.createBiquadFilter();filter.type='lowpass';filter.frequency.value=kind==='rain'?900:450;noiseSource.connect(filter);filter.connect(gain);noiseSource.start();}
 button.textContent='Berhenti';
}
$$('.sound-btn').forEach(b=>b.addEventListener('click',()=>playSound(b.dataset.sound,b)));
if($('#volume'))$('#volume').addEventListener('input',e=>{if($('#volumeValue'))$('#volumeValue').textContent=e.target.value+'%';if(gain)gain.gain.value=(e.target.value/100)*0.12;});

// Eye rest 20-20-20
function eyeRest(){let left=20;toast('Istirahat mata dimulai. Lihat objek jauh selama 20 detik.');const btn=$('#eyeNav');if(btn)btn.textContent='Istirahat: '+left+' detik';const t=setInterval(()=>{left--;if(btn)btn.textContent='Istirahat: '+left+' detik';if(left<=0){clearInterval(t);if(btn)btn.textContent='◉ Istirahat Mata (20–20–20)';fetch('api/save_eye_break.php',{method:'POST'}).catch(()=>{});toast('Selesai! Silakan kembali beraktivitas.');}},1000);}
if($('#eyeNav'))$('#eyeNav').addEventListener('click',eyeRest);

// Journal range
if($('#stress'))$('#stress').addEventListener('input',e=>$('#stressValue').textContent=e.target.value);

// Coach suggestions
const suggestions={
 stress:'Coba berhenti sejenak, tarik napas perlahan, lalu tulis satu hal yang bisa kamu kerjakan sekarang. Pecah tugas besar menjadi langkah kecil.',
 tired:'Ambil jeda dari layar, minum air putih, berdiri dan lakukan peregangan ringan. Jika memungkinkan, atur waktu istirahat yang cukup.',
 focus:'Pilih satu tugas prioritas, jauhkan notifikasi yang tidak diperlukan, lalu gunakan sesi fokus 25 menit dan istirahat 5 menit.',
 calm:'Duduk dengan nyaman, rilekskan bahu, dan coba latihan pernapasan terpandu. Kamu tidak harus menyelesaikan semuanya sekaligus.'
};
$$('[data-coach]').forEach(b=>b.addEventListener('click',()=>{if($('#coachAnswer'))$('#coachAnswer').textContent=suggestions[b.dataset.coach];}));
renderTimer();
