<?php
global $db;
?>

<div class="container">
    <div class="row">
        <div class="col-sm-12">
            <h4 class="dashed-title"><?php echo CITIESDISTRICTS; ?>
                <a href="<?php echo base_url(); ?>panel.php" style="float: left;font-size: small;"
                   class="btn btn-warning back">
                    <i class="fa fa-arrow-left"></i>
                </a>
            </h4>
        </div>
        <div class="col-sm-12">
            <div class="row">
                <form action="" method="post">
                    <div class="col-sm-6">
                        <label>استان ها (ولایت)</label>
                        <div class="row margin-h">
                            <div class="col-sm-9">
                                <input type="hidden" name="submited" value="1">
                                <select class="form-control province2 text-center" name="province2">
									<?php
									$provinces = $db->query( "select * from city" );
									foreach ( $provinces as $province ) {
										echo "<option value='" . $province['id'] . "'>" . $province['city_fa'] . "/" . $province['city_en'] . "</option>";
									}
									?>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <a href="<?php echo base_url() . 'admin/content.php?type=add-province'; ?>"
                                   class="btn btn-block btn-default">+</a>
                            </div>
                        </div>

                    </div>
                </form>

                <form action="" method="post">
                    <div class="col-sm-6">
                        <label>شهرها (ولسوالی)</label>
                        <div class="row margin-h">
                            <div class="col-sm-9">
                                <input type="hidden" name="submited" value="1">
                                <select class="form-control district2 text-center" name="district2">
                                    <option disabled="disabled"
                                            selected="selected"><?php echo CHOOSE_DISTRICT; ?></option>
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <a href="<?php echo base_url() . 'admin/content.php?type=add-district'; ?>"
                                   class="btn btn-block btn-default">+</a>
                            </div>
                        </div>

                    </div>
                </form>
                <div class="col-sm-12">
                    <input type="submit" class="btn btn-block btn-success margin-h btn-lg"
                           value="<?php echo translator( 'ذخیره', 'save' ); ?>">
                </div>

            </div>

            </form>
        </div>
    </div>
</div>