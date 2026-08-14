function toggleShow(){
	$("#show").css("display","none");
	$("#hide").css("display","inline");
	$("#login-form").animate({ height: 'show', opacity: 'show' }, 'slow');
	$("#uname").focus();
}
function toggleHide(){
	$("#show").css("display","inline");
	$("#hide").css("display","none");
	$("#login-form").animate({ height: 'hide', opacity: 'hide' }, 'slow');
}
function showEditPane(){
	 $.blockUI({ 
		message: $('#border-div'),
		css: { 
			border: 'none', 
			top:  ($(window).height() - $('#border-div').height()) /2 + 'px', 
			left: ($(window).width() - $('#border-div').width()) /2 + 'px', 
		} 
	}); 
}
function hidePane(){
	$.unblockUI();
}