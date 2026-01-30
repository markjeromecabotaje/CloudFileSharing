<!-- Css Style -->
<style>
			.small-txt {
				font-size:13.5px; 
			}
			.filelistdown{
				display:none;
				}
			.showStorage {
				height: 100px;
				width: 50%;
			}
			span:hover {
				background-color: #C7E9FE;
				}
				
			.loader{
			  position: fixed;
			  left: 0px;
			  top: 0px;
			  width: 100%;
			  height: 100%;
			  opacity:0.7;
			  z-index: 9999;
			  background: url('//c.tenor.com/u6KPUJfBVuAAAAAC/loading-pending.gif') 
						  50% 50% no-repeat rgb(249,249,249);
			}
			legend.scheduler-border {
				width:inherit; /* Or auto */
				padding:0 10px; /* To give a bit of padding on the left and right */
				border-bottom:none;
			}
			

			input[type="checkbox"].switch_1{
	font-size: 30px;
	-webkit-appearance: none;
	   -moz-appearance: none;
	        appearance: none;
	width: 3.5em;
	height: 1.5em;
	background: #ddd;
	border-radius: 3em;
	position: relative;
	cursor: pointer;
	outline: none;
	-webkit-transition: all .2s ease-in-out;
	transition: all .2s ease-in-out;
  }
  
  input[type="checkbox"].switch_1:checked{
	background: #0ebeff;
  }
  
  input[type="checkbox"].switch_1:after{
	position: absolute;
	content: "";
	width: 1.5em;
	height: 1.5em;
	border-radius: 50%;
	background: #fff;
	-webkit-box-shadow: 0 0 .25em rgba(0,0,0,.3);
	        box-shadow: 0 0 .25em rgba(0,0,0,.3);
	-webkit-transform: scale(.7);
	        transform: scale(.7);
	left: 0;
	-webkit-transition: all .2s ease-in-out;
	transition: all .2s ease-in-out;
  }
  
  input[type="checkbox"].switch_1:checked:after{
	left: calc(100% - 1.5em);
  }

  .swal2-container {
  z-index: 300000;
  }

</style>