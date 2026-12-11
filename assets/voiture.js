const addImage = document.querySelector('#add-image')
addImage.addEventListener('click', () => {
    const widgetCounter = document.querySelector('#widgets-counter')
    const index = +widgetCounter.value 
    const galeries = document.querySelector('#voiture_galeries')
    const prototype = galeries.dataset.prototype.replace(/__name__/g, index)
    galeries.insertAdjacentHTML('beforeend', prototype)
    widgetCounter.value = index + 1
    handleDeleteButtons() 
})

const updateCounter = () => {
    const count = document.querySelectorAll('#voiture_galeries div.form-group').length
    document.querySelector('#widgets-counter').value = count
}
const handleDeleteButtons = () => {
    var deletes = document.querySelectorAll("button[data-action='delete']")
    deletes.forEach(button => {
        button.addEventListener('click', () => {
            const target = button.dataset.target
            const elementTarget = document.querySelector(target)
            if (elementTarget) {
                elementTarget.remove()
            }
        })
    })
}

updateCounter()
handleDeleteButtons()