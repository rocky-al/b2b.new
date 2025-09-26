var phoneText = "Please enter 10 digit number";
var teleReg = /^[0-9]{10}$/;

var panText = "Please enter a valid PAN number (e.g. ABCDE1234F)";
var panReg = /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/;

var emailValidators = {
    validators: {
        stringCase: {
            message: "The Email must be in lowercase",
            case: "lower",
        },
        /* regexp: {
            regexp: '^[^@\\s]+@([^@\\s]+\\.)+[^@\\s]+$',
            message: 'Not a valid Email, Please enter valid email address.'
        }, */
        notEmpty: {
            message: "The Email is required and cannot be empty.",
        },
        stringLength: {
            max: 150,
            message: "The Email must less than 30 characters",
        },
    },
};

$("#profile").bootstrapValidator({
    excluded: ":disabled, :hidden",
    framework: "bootstrap",
    fields: {
        name: {
            validators: {
                notEmpty: {
                    message: "The name is required and cannot be empty",
                },
            },
        },
        phone_number: {
            validators: {
                notEmpty: {
                    message: "The Phone Number field is required.",
                },
                regexp: {
                    regexp: teleReg,
                    message: phoneText,
                },
            },
        },
    },
});

// user
$("#add_user").bootstrapValidator({
    excluded: [":disabled", ":hidden", ":not(:visible)"],
    fields: {
        user_type: {
            validators: {
                notEmpty: {
                    message: "The Role is required.",
                },
            },
        },
        name: {
            validators: {
                notEmpty: {
                    message: "The Name is required.",
                },
            },
        },
        phone_number: {
            validators: {
                notEmpty: {
                    message: "The Phone Number field is required.",
                },
                regexp: {
                    regexp: teleReg,
                    message: phoneText,
                },
            },
        },
        email: emailValidators,
        password: {
            validators: {
                notEmpty: {
                    message: "New Password is required and cannot be empty.",
                },
            },
        },
        password_confirmation: {
            validators: {
                notEmpty: {
                    message:
                        "Confirm Password is required and cannot be empty.",
                },
                identical: {
                    field: "password",
                    message: "Confirm Password must be same as password",
                },
            },
        },
    },
});

$("#edit_user").bootstrapValidator({
    excluded: [":disabled", ":hidden", ":not(:visible)"],
    fields: {
        name: {
            validators: {
                notEmpty: {
                    message: "The Name is required.",
                },
            },
        },
        phone_number: {
            validators: {
                notEmpty: {
                    message: "The Phone Number field is required.",
                },
                regexp: {
                    regexp: teleReg,
                    message: phoneText,
                },
            },
        },
        email: emailValidators,
    },
});

// provider
$("#add_provider").bootstrapValidator({
    excluded: [":disabled", ":hidden", ":not(:visible)"],
    fields: {
        name: {
            validators: {
                notEmpty: {
                    message: "The Name is required.",
                },
            },
        },
        image: {
            validators: {
                notEmpty: {
                    message: "The Image is required.",
                },
                file: {
                    extension: "jpg,jpeg,png",
                    type: "image/jpeg,image/png",
                    message: "Allowed only jpg, jpeg and png type image.",
                },
            },
        },
    },
});

$("#edit_provider").bootstrapValidator({
    excluded: [":disabled", ":hidden", ":not(:visible)"],
    fields: {
        name: {
            validators: {
                notEmpty: {
                    message: "The Name is required.",
                },
            },
        },
        image: {
            validators: {
                file: {
                    extension: "jpg,jpeg,png",
                    type: "image/jpeg,image/png",
                    message: "Allowed only jpg, jpeg and png type image.",
                },
            },
        },
    },
});

function ajaxLoaderStart() {
    if (jQuery("body").find("#resultLoading").attr("id") != "resultLoading") {
        jQuery("body").append(
            '<div id="resultLoading" style="display:none"><div><img src="' +
                BASE_URL +
                '/public/assets/img/ajax-loader.gif"><div></div></div><div class="bg"></div></div>'
        );
    }

    jQuery("#resultLoading").css({
        width: "100%",
        height: "100%",
        position: "fixed",
        "z-index": "10000000",
        top: "0",
        left: "0",
        right: "0",
        bottom: "0",
        margin: "auto",
    });

    jQuery("#resultLoading .bg").css({
        background: "#000000",
        opacity: "0.7",
        width: "100%",
        height: "100%",
        position: "absolute",
        top: "0",
    });

    jQuery("#resultLoading>div:first").css({
        width: "250px",
        height: "75px",
        "text-align": "center",
        position: "fixed",
        top: "0",
        left: "0",
        right: "0",
        bottom: "0",
        margin: "auto",
        "font-size": "16px",
        "z-index": "10",
        color: "#ffffff",
    });

    jQuery("#resultLoading .bg").height("100%");
    jQuery("#resultLoading").fadeIn(300);
    jQuery("body").css("cursor", "wait");
}
function ajaxLoaderStop() {
    jQuery("#resultLoading .bg").height("100%");
    jQuery("#resultLoading").fadeOut(300);
    jQuery("body").css("cursor", "default");
}

function submitSort(sortBy) {
    const currentSort = sortBy ?? "id";
    const currentOrder = sortOrder ?? "desc";

    let newOrder = "asc";
    if (currentSort === sortBy && currentOrder === "asc") {
        newOrder = "desc";
    }

    document.getElementById("sortInput").value = sortBy;
    document.getElementById("orderInput").value = newOrder;
    document.getElementById("sortForm").submit();
}

// multicheck start
$("body").delegate("#multicheck", "click", function (e) {
    // alert('!!');
    var aa = document.getElementById("multicheck");
    checked = aa.checked;
    $(".item_multicheck").each(function (e) {
        //alert($(this).attr('disabled'));
        if (
            $(this).attr("readonly") != "readonly" &&
            $(this).attr("disabled") != "disabled"
        ) {
            $(this).prop("checked", checked);
        }
    });
});

$("body").delegate("#BulkSubmit", "click", function (e) {
    e.preventDefault();
    ajaxLoaderStart();
    const el = document.getElementById("BulkAction");
    const formAction = el.options[el.selectedIndex].value;
    if (formAction != "") {
        if ($(".item_multicheck:checked").length === 0) {
            ajaxLoaderStop();
            alert("Please select atleast one checkbox.");
        } else {
            let selectedValues = [];
            $(".item_multicheck:checked").each(function (e) {
                selectedValues.push($(this).val());
            });
            $('input[name="hidden_ids[]"]').val(selectedValues.join(","));

            $("#sortForm").append(
                '<input type="hidden" name="action" value="' + formAction + '">'
            );

            $("#sortForm").submit();
            ajaxLoaderStop();
        }
    } else {
        ajaxLoaderStop();
        alert("invalid action");
    }
});
// multicheck end
