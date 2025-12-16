let time = 60;
let score = 0;
let streak = 0;

let timer = setInterval(()=>{
    time--;
    document.getElementById("time").innerHTML = time;
    if(time<=0){
        clearInterval(timer);
        alert("Time Up!");
    }
},1000);

function submitAnswers(set_id){
    let form = document.getElementById("answers");
    let data = new FormData(form);
    data.append("set_id", set_id);

    fetch("api.php",{
        method:"POST",
        body:data
    })
    .then(r=>r.json())
    .then(res=>{
        document.getElementById("result").innerHTML =
            `Correct: ${res.correct}/10 | Score: ${res.score} | Streak: ${res.streak}`;

        score += res.score;
        streak = res.streak;

        document.getElementById("score").innerHTML = score;
        document.getElementById("streak").innerHTML = streak;
    });
}
