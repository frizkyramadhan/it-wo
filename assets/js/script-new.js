function searchAsset() {
    $('#asset-list').html('');
    $.ajax({
        url: 'http://192.168.32.37/arka-rest-server/api/araimv2',
        type: 'get',
        datatype: 'json',
        data: {
            'arka-key': 'arka123',
            'inventory_no': $('#no-inv').val(),
            'asset_name': $('#nama-aset').val(),
            'brand_name': $('#merk').val(),
            'model_asset': $('#model').val(),
            'serial_no': $('#sn').val(),
            'fullname': $('#nama').val(),
            'project_code': $('#kode-project').val()
        },
        success: function(result) {
            console.log(result);
            if (result.status == true) {
                let movies = result.data;
                console.log(movies);
                var trHTML = '';
                trHTML += 
                `<div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" width="100%">
                        <tr>
                            <th>No</th>
                            <th>Asset</th>
                            <th>Merk</th>
                            <th>Model</th>
                            <th>S/N</th>
                            <th>PIC</th>
                            <th>Project</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>`
                $.each(movies, function(i, data) {
                    trHTML += 
                    `<tr>
                        <td>` + data.inventory_no + `</td>
                        <td>` + data.asset_name + `</td>
                        <td>` + data.brand_name + `</td>
                        <td>` + data.model_asset + `</td>
                        <td class="string-title">` + data.serial_no + `</td>
                        <td>` + data.fullname + `</td>
                        <td>` + data.project_code + `</td>
                        <td>` + data.inventory_status + `</td>
                        <td>
                            <button id="pick-asset" value="`+data.id+`" type="button" 
                            class="btn btn-primary" data-dismiss="modal" data-toggle="tooltip" data-placement="left" title="Select this asset!" onclick="change(`+data.id+`)"><i class="fa fa-check-square-o"></i></button>
                        </td>
                    </tr>`;
                });
                trHTML += '</table></div>';
                $('#asset-list').append(trHTML);
            } else {
                $('#asset-list').html(`
                <div class="form-group alert alert-danger">
                    <h4 class="text-center">` + result.message + `</h4>
                </div>`);
            }
        }
    });
}

function change(x){
    $('#getAsset').html('');
    $.ajax({
        url: 'http://192.168.32.37/arka-rest-server/api/araimv2',
        type: 'get',
        datatype: 'json',
        data: {
            'arka-key': 'arka123',
            'id': x
        },
        success: function(result) {
            console.log(result);
            if (result.status == true) {
                let asset = result.data;
                var trHTML = '';
                trHTML += 
                `<table class="table" style="border:0">
                    <tr>
                        <td>Asset</td>
                        <td>:</td>
                        <td><b>`+asset[0].asset_name+`</b></td>
                    </tr>
                    <tr>
                        <td>Merk</td>
                        <td>:</td>
                        <td><b>`+asset[0].brand_name+`</b></td>
                    </tr>
                    <tr>
                        <td>Model</td>
                        <td>:</td>
                        <td><b>`+asset[0].model_asset+`</b></td>
                    </tr>
                    <tr>
                        <td>S/N</td>
                        <td>:</td>
                        <td><b>`+asset[0].serial_no+`</b></td>
                    </tr>
                    <tr>
                        <td>PIC</td>
                        <td>:</td>
                        <td><b>`+asset[0].fullname+`</b></td>
                    </tr>
                    <tr>
                        <td>Project</td>
                        <td>:</td>
                        <td><b>`+asset[0].project_code+`</b></td>
                    </tr>
                    <tr>
                        <td>Status</td>
                        <td>:</td>
                        <td><b>`+asset[0].inventory_status+`</b></td>
                    </tr>`
                '</table>';
                $('#getAsset').append(trHTML);
                $('#asset_id').val(x);
            } else {
                $('#getAsset').html(`
                <div class="form-group alert alert-danger">
                    <h4 class="text-center">` + result.message + `</h4>
                </div>`);
            }
        }
    });
}

$('#search-button').on('click', function() {
    searchAsset();
});

$('#reset-button').on('click', function() {
    $('#no-inv').val('');
    $('#nama-aset').val('');
    $('#merk').val('');
    $('#model').val('');
    $('#sn').val('');
    $('#nama').val('');
    $('#kode-project').val('');
});

$('#no-inv, #nama-aset, #merk, #model, #sn, #nama, #kode-project').on('keyup', function(e) {
    if (e.keyCode === 13) {
        searchAsset();
    }
});

function getAssetByID(id) {
    $('#asset-detail').html('');
    $.ajax({
        url: 'http://192.168.32.37/arka-rest-server/api/araimv2',
        type: 'get',
        datatype: 'json',
        data: {
            'arka-key': 'arka123',
            'id': id
        },
        success: function(result) {

            if (result.status == true) {
                let asset = result.data;
                var trHTML = '';
                trHTML += 
                `<table class="table" style="border:0">
                    <tr>
                        <td>No</td>
                        <td>:</td>
                        <td>`+asset[0].inventory_no+`</td>
                    </tr>
                    <tr>
                        <td>Asset</td>
                        <td>:</td>
                        <td>`+asset[0].asset_name+`</td>
                    </tr>
                    <tr>
                        <td>Merk</td>
                        <td>:</td>
                        <td>`+asset[0].brand_name+`</td>
                    </tr>
                    <tr>
                        <td>Model</td>
                        <td>:</td>
                        <td>`+asset[0].model_asset+`</td>
                    </tr>
                    <tr>
                        <td>S/N</td>
                        <td>:</td>
                        <td>`+asset[0].serial_no+`</td>
                    </tr>
                    <tr>
                        <td>PIC</td>
                        <td>:</td>
                        <td>`+asset[0].fullname+`</td>
                    </tr>
                    <tr>
                        <td>Project</td>
                        <td>:</td>
                        <td>`+asset[0].project_code+`</td>
                    </tr>
                    <tr>
                        <td>Status</td>
                        <td>:</td>
                        <td>`+asset[0].inventory_status+`</td>
                    </tr>`
                '</table>';
                $('#asset-detail').append(trHTML);
            } else {
                $('#asset-detail').html(`
                <div class="form-group alert alert-danger">
                    <h4 class="text-center">` + result.message + `</h4>
                </div>`);
            }
        }
    });
}

function checkSpec(id) {
	var id_perbekalan = id;
	$.ajax({
		url: 'http://192.168.32.37/arka-rest-server/api/araimv2/assetWithSpec',
		type: 'get',
		datatype: 'json',
		data: {
		    'arka-key': 'arka123',
		    'id': id_perbekalan
		},
		success: function(spesifikasi) {
            console.log(spesifikasi);
		    if (spesifikasi.status == true) {
			  let spec = spesifikasi.data;
			  $.each(spec, function(i, data) { 
				if($('#check'+i).prop('checked')) {
					$("#id_damage_"+i).prop('disabled',false);
					$("#id_spesifikasi_"+i).prop('disabled',false);
					$("#rows_"+i).prop('disabled',false);
					$("#damage_"+i).prop('disabled',false);
					$("#cost_"+i).prop('disabled',false);
					$("#remarks_"+i).prop('disabled',false);
				} else {
					$("#id_damage_"+i).prop('disabled',true);
					$("#id_spesifikasi_"+i).prop('disabled',true);
					$("#rows_"+i).prop('disabled',true);
					$("#damage_"+i).prop('disabled',true);
					$("#cost_"+i).prop('disabled',true);
					$("#remarks_"+i).prop('disabled',true);
				}
			  });
		    } else {
			  $("#spec-list").html(
				`<div class="form-group alert alert-danger">
				    <h4 class="text-center">` + spesifikasi.message + `</h4>
				</div>`
			  );
		    }
		},
	  });
}