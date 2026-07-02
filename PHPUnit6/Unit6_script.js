//Include jQuery
var jQueryScript = document.createElement('script');  
jQueryScript.setAttribute('src','https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js');
document.head.appendChild(jQueryScript);
$(document).ready(function(){
    $("#submitButton").click(function(e){
        e.preventDefault(); 
        var fname = $("#first_name").val();
        var lname = $("#last_name").val();
        var email = $("#email").val();
        var pid = $("#pet").val();
        var quantity = $("#quantity").val();
        var in_stock = $('#pet').find(":selected").attr('data-stock');
        var ts = $("#time_stamp").val();
        // Returns successful data submission message when the entered information is stored in database.
        var dataString = 'first_name='+ fname + '&last_name='+ lname + '&email='+ email + '&pid='+ pid + '&quantity=' + quantity + '&time_stamp=' + ts;
        if(fname==''||lname==''||email==''||pid==''||quantity==''||ts==''){
            alert("Please fill all boxes.");
        }else if(Number(pid) == NaN || (Number(pid) < 1 || Number(pid) > 5)){
            alert("Please choose a product.")
        }else if(Number(quantity) > Number(in_stock)){
            alert("Quantity entered (" + quantity + ") is greater than quantity in stock (" + in_stock + ").")
        }else if(Number(quantity) > 100 || Number(quantity) < 1){
            alert("Please choose a quantity between 1 and 100. Contact a sales representative for larger orders.")
        }else{
            // AJAX Code To Submit Form.
            $.ajax({type: "POST",
                    url: "Unit5_ajax_submit.php",
                    data: dataString,
                    cache: false,
                    success: function(result){
                        alert(result);
                    }
                });
        }
        return false;
    });
});