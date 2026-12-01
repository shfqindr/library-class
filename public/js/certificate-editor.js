console.log("editor loaded");

document.addEventListener("DOMContentLoaded", function () {

    console.log("DOM READY");


    const editor = document.getElementById("certificate-editor");

    console.log("EDITOR:", editor);

    // Kalau editor tidak ada di halaman ini, hentikan script (tidak perlu jalan)
    if (!editor) {
        console.warn("certificate-editor.js: #certificate-editor tidak ditemukan di halaman ini, script dihentikan.");
        return;
    }

  const elements = {

    number: {
        el: document.getElementById("editor-number"),
        top: document.getElementById("number_top"),
        right: document.getElementById("number_right"),
        font: document.getElementById("number_font_size")
    },


    name: {
        el: document.getElementById("editor-name"),
        top: document.getElementById("name_top"),
        left: document.getElementById("name_left"),
        font: document.getElementById("name_font_size")
    },


    description: {
        el: document.getElementById("editor-description"),
        top: document.getElementById("description_top"),
        left: document.getElementById("description_left"),
        width: document.getElementById("description_width"),
        font: document.getElementById("description_font_size")
    }

};


    console.log("ELEMENTS:", elements);




    let selected = null;


    /*
    |--------------------------------------------------------------------------
    | Default Position
    |--------------------------------------------------------------------------
    */

    const defaultPosition = {

        number:{
            top:1.5,
            right:2,
            font:12
        },

        name:{
            top:10.5,
            left:14.85,
            font:34
        },

        description:{
            top:12.5,
            left:14.85,
            width:80,
            font:14
        }

    };


    /*
    |--------------------------------------------------------------------------
    | Convert CM ke PX
    |--------------------------------------------------------------------------
    */

    function cmToPxX(cm){

        return (cm / 29.7) * editor.offsetWidth;

    }


    function cmToPxY(cm){

        return (cm / 21) * editor.offsetHeight;

    }


    /*
    |--------------------------------------------------------------------------
    | Convert PX ke CM
    |--------------------------------------------------------------------------
    */

    function pxToCmX(px){

        return (px / editor.offsetWidth) * 29.7;

    }


    function pxToCmY(px){

        return (px / editor.offsetHeight) * 21;

    }


    /*
    |--------------------------------------------------------------------------
    | Load Existing Position
    |--------------------------------------------------------------------------
    */

    function loadPosition(){

        // nomor
        if (elements.number.el && elements.number.top && elements.number.right && elements.number.font) {

            elements.number.el.style.top =
                cmToPxY(
                    elements.number.top.value ||
                    defaultPosition.number.top
                )+"px";


            elements.number.el.style.right =
                cmToPxX(
                    elements.number.right.value ||
                    defaultPosition.number.right
                )+"px";


            elements.number.font.value =
                elements.number.font.value ||
                defaultPosition.number.font;


            elements.number.el.style.fontSize =
                elements.number.font.value+"px";

        }


      // nama
if (elements.name.el && elements.name.top && elements.name.left && elements.name.font) {


    elements.name.el.style.top =
        cmToPxY(
            elements.name.top.value ||
            defaultPosition.name.top
        )+"px";


    elements.name.el.style.left =
        cmToPxX(
            elements.name.left.value ||
            defaultPosition.name.left
        )+"px";


    // karena left adalah titik tengah
    elements.name.el.style.transform =
        "translateX(-50%)";


    elements.name.el.style.fontSize =
        (elements.name.font.value ||
        defaultPosition.name.font)+"px";

}


      // description
if (elements.description.el && elements.description.top && elements.description.left && elements.description.width && elements.description.font) {


    elements.description.el.style.top =
        cmToPxY(
            elements.description.top.value ||
            defaultPosition.description.top
        )+"px";


   elements.description.el.style.left =
    cmToPxX(
        elements.description.left.value ||
        defaultPosition.description.left
    )+"px";


elements.description.el.style.transform =
    "translateX(-50%)";

    elements.description.el.style.width =
        (elements.description.width.value ||
        defaultPosition.description.width)+"%";


    elements.description.el.style.fontSize =
        (elements.description.font.value ||
        defaultPosition.description.font)+"px";



        }

    }



    /*
    |--------------------------------------------------------------------------
    | Update Database Input
    |--------------------------------------------------------------------------
    */


    function savePosition(type){


        let item = elements[type];

        if (!item || !item.el) return;

        let rect =
            item.el.getBoundingClientRect();


        let parent =
            editor.getBoundingClientRect();



        let x =
    rect.left -
    parent.left +
    (rect.width / 2);


let y =
    rect.top -
    parent.top;



        if(type==="number"){

            if (item.top) {
                item.top.value =
                    pxToCmY(y).toFixed(2);
            }

            if (item.right) {
                item.right.value =
                    pxToCmX(
                        editor.offsetWidth -
                        x -
                        rect.width
                    ).toFixed(2);
            }


        }


   else {


    if (item.top) {

        item.top.value =
            pxToCmY(y).toFixed(2);

    }


    if (item.left) {


        let positionX;


        // Nama mahasiswa pakai titik tengah
        if(type === "name"){

            positionX =
                x;

        }


   else if(type==="description"){

    positionX =
        rect.left - parent.left + (rect.width / 2);

}



        item.left.value =
            pxToCmX(positionX).toFixed(2);


    }

}


        if(item.font){

            item.font.value =
                parseInt(
                    item.el.style.fontSize
                );

        }


        if(item.width){

            item.width.value =
                parseFloat(
                    item.el.style.width
                );

        }

  }  

    /*
    |--------------------------------------------------------------------------
    | Select Element
    |--------------------------------------------------------------------------
    */


    document
    .querySelectorAll(".draggable")
    .forEach(function(el){


        el.addEventListener(
            "click",
            function(e){

                e.stopPropagation();

                selected = el;


                let selectedElementInput =
                document.getElementById(
                    "selected-element"
                );

                if (selectedElementInput) {
                    selectedElementInput.value =
                    el.id;
                }


                let type =
                el.id.replace(
                    "editor-",
                    ""
                );


                let item =
                elements[type];


                let selectedFontInput =
                document.getElementById(
                    "selected-font"
                );

                if (selectedFontInput && item && item.el) {
                    selectedFontInput.value =
                    parseInt(
                        item.el.style.fontSize
                    );
                }


            }
        );



    });




    /*
    |--------------------------------------------------------------------------
    | Drag System
    |--------------------------------------------------------------------------
    */

  if (typeof interact !== "undefined") {

    interact(".draggable").draggable({

        listeners: {

            move(event) {

                const target = event.target;

                let x = (parseFloat(target.dataset.x) || 0) + event.dx;
                let y = (parseFloat(target.dataset.y) || 0) + event.dy;

                target.dataset.x = x;
                target.dataset.y = y;

                let type = target.id.replace("editor-", "");

              if(type === "name"){

    target.style.transform =
    `translate(calc(-50% + ${x}px), ${y}px)`;

}
else{

    target.style.transform =
    `translate(${x}px, ${y}px)`;

}
            }

        }

    });


    } else {

        console.warn("certificate-editor.js: library 'interact.js' tidak ditemukan, fitur drag tidak aktif.");

    }




    /*
    |--------------------------------------------------------------------------
    | Font Size Change
    |--------------------------------------------------------------------------
    */


const fontInput =
document.getElementById("selected-font");


if(fontInput){

    fontInput.addEventListener(
        "input",
        function(){

            if(!selected)
                return;


            selected.style.fontSize =
            this.value+"px";


            let type =
            selected.id.replace(
                "editor-",
                ""
            );


            savePosition(type);

        }
    );

}




    /*
    |--------------------------------------------------------------------------
    | Reset
    |--------------------------------------------------------------------------
    */


    const resetButton =
    document.getElementById("reset-layout");

    if (resetButton) {

        resetButton.addEventListener(
            "click",
            function(){


                Object.keys(elements)
                .forEach(function(type){


                    let item =
                    elements[type];

                    if (!item.el) return;


                    item.el.style.transform = "";
                    item.el.dataset.x=0;
                    item.el.dataset.y=0;


                });


                loadPosition();


            }
        );

    }



    /*
    |--------------------------------------------------------------------------
    | Start
    |--------------------------------------------------------------------------
    */


    loadPosition();


});