<?php
// PHP hanya sebagai wrapper
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Terima Kasih & Permohonan Maaf</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}
body{
    background:#b3e5fc;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    overflow:hidden;
}
body::after{
    content:"";
    position:fixed;
    inset:0;
    background:linear-gradient(120deg,#b3e5fc,#e1f5fe,#bbdefb);
    background-size:400% 400%;
    animation:bgmove 12s ease infinite;
    z-index:-3;
}
@keyframes bgmove{
    0%{background-position:0% 50%}
    50%{background-position:100% 50%}
    100%{background-position:0% 50%}
}

/* CARD */
.card{
    background: linear-gradient(135deg,#e3f2fd,#ffffff);
    width:350px;
    min-height:250px;
    border-radius:20px;
    box-shadow:0 15px 30px rgba(161, 152, 152, 0.25);
    padding:25px;
    text-align:center;
    animation:fade 1s ease;
    position:relative;
    overflow:hidden;
}
.card::before{
    content:"";
    position:absolute;
    inset:0;
    background:
        radial-gradient(circle, rgba(255,255,255,0.3) 10%, transparent 11%) 0 0,
        radial-gradient(circle, rgba(255,255,255,0.3) 10%, transparent 11%) 10px 10px;
    background-size:20px 20px;
    border-radius:20px;
    pointer-events:none;
    z-index:0;
}

/* TEXT */
h2{color:#0277bd;margin-bottom:15px;}
p{font-size:16px;color:#333;line-height:1.7;}
button{
    margin-top:25px;
    padding:10px 25px;
    background:#0288d1;
    color:white;
    border:none;
    border-radius:30px;
    font-size:16px;
    cursor:pointer;
    transition:.3s;
}
button:hover{background:#01579b;transform:scale(1.05);}
@keyframes fade{from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);}}

/* HEART & FLOWER */
.heart{position:absolute;bottom:-30px;font-size:20px;animation:float 5s linear infinite;color:red;}
@keyframes float{to{transform:translateY(-120vh);opacity:0;}}

/* BUBBLE */
.bubble{position:absolute;bottom:-100px;background:rgba(255,255,255,0.5);border-radius:50%;animation:bubbleUp linear infinite;}
@keyframes bubbleUp{to{transform:translateY(-120vh);opacity:0;}}

/* SPARKLE */
.sparkle{position:absolute;color:white;font-size:14px;animation:spark 3s linear infinite;}
@keyframes spark{0%{opacity:0;transform:scale(0);}50%{opacity:1;transform:scale(1);}100%{opacity:0;transform:scale(0);}}

/* STAFF POPUP DARI BAWAH */
.staff-popup{
    position:absolute;
    font-size:14px;
    font-weight:bold;
    color:#0277bd;
    opacity:0.9;
    pointer-events:none;
    white-space:nowrap;
}
</style>
</head>
<body>

<audio id="bgMusic" autoplay loop>
    <source src="musik.mp3" type="audio/mpeg">
    Browser kamu tidak mendukung audio.
</audio>

<div class="card" id="content">
<h2>Assalamualaikum 🤍</h2>
<p>Ada sedikit pesan dari Bintan <br>Mohon dibaca sampai akhir ya 😊</p>
<button onclick="nextPage()">Buka Pesan</button>
</div>

<script>
const music=document.getElementById("bgMusic");
music.volume=0.2;

let page=0;
const staffNames=["Bu Esty","Bu Zulfa","Bu Tina","Bu Mekar","Bu Via","Bu Atik","Bu Deni",
"Bu Fifit","Kak Jenita","Kak Sella","Kak Uung","Bu Wiwin","Nenek","Pak Iwan",
"Pak Asrobi","Pak Heri"];

function nextPage(){
    const content=document.getElementById("content");
    if(page==0){
        content.innerHTML=`
        <h2>Terima Kasih 🙏</h2>
        <p>
        Terima kasih atas semua bimbingan, arahan, dan kesabaran
        selama saya menjalani magang di sini.
        Banyak hal baru yang saya pelajari, dan semuanya sangat berarti
        untuk perjalanan saya ke depan.
        </p>
        <button onclick="nextPage()">Lanjut</button>`;
    }else if(page==1){
        content.innerHTML=`
        <h2>Permohonan Maaf 😔</h2>
        <p>
        Saya mohon maaf sebesar-besarnya apabila selama magang
        saya pernah melakukan kesalahan, bersikap kurang sopan,
        atau belum bisa maksimal dalam membantu.
        </p>
        <button onclick="nextPage()">Lanjut</button>`;
    }else if(page==2){
        content.innerHTML=`
        <h2>Doa & Harapan 🌱</h2>
        <p>
        Semoga Bapak/Ibu selalu diberikan kesehatan,
        kelancaran rezeki, dan keberkahan dalam setiap aktivitas.
        Semoga semua kebaikan dibalas Allah dengan sebaik-baiknya balasan.
        </p>
        <button onclick="nextPage()">Lanjut</button>`;
    }else if(page==3){
        content.innerHTML=`
        <h2>🌸 Terima Kasih 🌸</h2>
        <p style="font-size:22px">
        Dengan penuh rasa hormat dan terima kasih<br><br>
        ❤️ 🌷 🌼 🌹 🌺 ❤️
        </p>`;
        spawnHearts();
        spawnStaffFromBottom(); // hanya di halaman terakhir
    }
    page++;
}

/* HEART & FLOWER */
function spawnHearts(){
    setInterval(()=>{
        const heart=document.createElement("div");
        heart.className="heart";
        heart.innerHTML=Math.random()>0.5?"❤️":"🌸";
        heart.style.left=Math.random()*100+"vw";
        heart.style.fontSize=(20+Math.random()*20)+"px";
        document.body.appendChild(heart);
        setTimeout(()=>heart.remove(),5000);
    },250);
}

/* BUBBLE */
setInterval(()=>{
    const bubble=document.createElement("div");
    bubble.className="bubble";
    let size=Math.random()*40+10;
    bubble.style.width=size+"px";
    bubble.style.height=size+"px";
    bubble.style.left=Math.random()*100+"vw";
    bubble.style.animationDuration=(6+Math.random()*6)+"s";
    document.body.appendChild(bubble);
    setTimeout(()=>bubble.remove(),12000);
},500);

/* SPARKLE */
setInterval(()=>{
    const sp=document.createElement("div");
    sp.className="sparkle";
    sp.innerHTML="✨";
    sp.style.left=Math.random()*100+"vw";
    sp.style.top=Math.random()*100+"vh";
    document.body.appendChild(sp);
    setTimeout(()=>sp.remove(),3000);
},400);

/* STAFF POPUP DARI BAWAH HANYA HALAMAN TERAKHIR */
function spawnStaffFromBottom(){
    setInterval(()=>{
        const popup=document.createElement("div");
        popup.className="staff-popup";
        popup.textContent=staffNames[Math.floor(Math.random()*staffNames.length)];

        // Mulai dari bawah layar
        const startX=Math.random() * (window.innerWidth - 100);
        const startY=window.innerHeight;
        popup.style.left=startX+"px";
        popup.style.top=startY+"px";

        document.body.appendChild(popup);

        // Animasi naik ke atas + sedikit horizontal abstrak
        let step=0;
        const angleX=(Math.random()*2-1)*2; // variasi horizontal
        const id=setInterval(()=>{
            step++;
            popup.style.top=(parseFloat(popup.style.top)-2.5)+"px"; // naik
            popup.style.left=(parseFloat(popup.style.left)+angleX)+"px"; 
            popup.style.opacity=1-(step/200);
            if(parseFloat(popup.style.top)<-50 || step>200){
                popup.remove();
                clearInterval(id);
            }
        },30);

    },600);
}
</script>
</body>
</html>
