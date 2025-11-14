<!------selection--------------------------------------------------------------------------------------->
<div class="sel-Option">
    <div class="center">
        <div class="row">
        <form name="cityForm" action="<?php echo base_url(); ?>search.php" method="get">
            <div class="col-sm-3">
                <select class="province form-control selectpicker" name="province" required>
                    <option disabled="disabled" selected="selected"><?PHP echo CHOOSE_PROVINCE; ?></option>
		            <?php
		            $cities = get_cities( translator( 'fa', 'en' ) );
		            foreach ( $cities as $city ) {
			            echo "<option  value='" . $city['id'] . "'>" . $city['name'] . "</option>";
		            }
		            ?>
                </select>
            </div>
            <!--------shahr-kabol------->
            <div class="col-sm-3">
                <select class="district form-control selectpicker" name="district" required>
                    <option disabled="disabled" selected="selected"><?php echo CHOOSE_DISTRICT; ?></option>
                </select>
            </div>

            <!--------place---->
            <div class="col-sm-3">
                <select class="type form-control selectpicker" name="type" required>
                    <option disabled selected><?php echo SEARCH_TYPE; ?></option>
                    <option value="1"><?php echo TORISM_PLACES; ?></option>
                    <option value="2"><?php echo HOTELS; ?></option>
                    <option value="3"><?php echo CITIES; ?></option>
                </select>
            </div>
            <!-----search---->
            <div class="col-sm-3">
                <input type="submit" class="btn btn-primary btn-block" value="<?php echo SEARCH; ?>">
            </div>
        </form>
        </div>
    </div>
</div>
<!-------------end------->