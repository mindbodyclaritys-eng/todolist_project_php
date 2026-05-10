

let userInput = document.querySelector('input')
let tasks = document.querySelector('.tasks-display')

const taskDisplay = () => {

    let inputValue = userInput.value
    console.log(inputValue)
    tasks.innerHTML += `
        <div class='style-cont'>
        <h3 class='task-style'>${inputValue}</h3>
        <img class='img-style' src='delete.png'></img>
        </div>
        `
    inputValue = ""
    console.log('enter')
}


const addBtnFunc = () => {
    taskDisplay()
}

userInput.addEventListener('keydown',(e)=>{
    if(e.key == 'Enter'){
        taskDisplay()
    }
})