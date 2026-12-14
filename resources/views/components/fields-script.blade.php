<script>

    //get form and input
    const fieldInput = document.getElementById('fieldInput');
    const inputForm = document.getElementById('createForm');
    const charDiv = document.getElementById('charDiv');
    const hiddenInput = document.createElement("input");
    const error = "";
    const fields = charDiv.children;
    let infoList;
    const fieldValue = "";


    inputForm.addEventListener('formdata', function(e){
        const infoListJSON = getInfo()
        e.formData.append('info', JSON.stringify(infoListJSON));
        e.preventDefault();

    });

    function checkIfEmpty(fieldValue){
        //kijk of leeg is
        if(fields.length !== 0){
            //kijk of er een veld is met zelfde waarde
            //nee: door
            //ja: stop
            const field = document.getElementById(fieldValue);
         if(field === null)
            {
                //if field does not exsist yet
                newField(fieldValue);
            }
            else if(field.getAttribute("id") === fieldValue){
                const errorModal = document.createElement('div');
                const errorBTN = document.createElement("button");
                errorBTN.setAttribute("@click", "show = false")
                errorModal.setAttribute("x-show", "show")
                errorModal.setAttribute("x-data", "{ show: true }")
                errorModal.setAttribute("class", "mb-4 flex items-center justify-between border px-4 py-3 rounded bg-red-100 border-red-300 text-red-800")
                errorModal.innerText = fieldValue+" bestaat al";
                errorBTN.innerText = "X";
                errorModal.append(errorBTN);
                charDiv.append(errorModal);



         }
            else{
                newField(fieldValue);
            }

        }
        else{
            newField(fieldValue);
        }
    }
    function newField(fieldValue){





        //create hidden one for submit
        hiddenInput.setAttribute("name", fieldValue);
        hiddenInput.setAttribute("id", 'info');
        hiddenInput.setAttribute("class", 'hidden');
        hiddenInput.value = JSON.stringify(infoList);


        //create label
        const newLabel = document.createElement("label");
        newLabel.textContent = fieldValue;
        newLabel.setAttribute("name", fieldValue);
        newLabel.setAttribute("for", fieldValue);
        newLabel.setAttribute("class", 'm-2');
        newLabel.setAttribute("id", fieldValue);

        //create input
        const newInput = document.createElement("input");
        newInput.setAttribute("name", fieldValue);
        newInput.setAttribute("id", 'info');



        //create delete
        const delBtn = document.createElement('button')
        delBtn.setAttribute("onclick", 'removeField(this.name);')
        delBtn.setAttribute("type", 'button')
        delBtn.setAttribute("name", fieldValue);
        delBtn.setAttribute("class", 'cursor-pointer bg-red border rounded-md p-4 m-4 h-10 ');
        delBtn.innerText= "X";

        charDiv.append(newLabel, newInput, delBtn);


    }

    //check inputs and labels
    function getInfo(){

        //get all inputs from infodiv
        const fieldInputs = charDiv.querySelectorAll(":scope > input");
        const infoList = Array.from(fieldInputs).map(input =>({name: input.name, value: input.value}));
        return infoList;



    }

    function removeField(name){
       //delete input and label where name is same as value
        const fields = charDiv.querySelectorAll(`[name="${name}"]`);
        fields.forEach((field)=>{ field.remove();});


    }


</script>
