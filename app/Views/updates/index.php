<div id="page-content" class="page-wrapper clearfix">
    <div class="row">
        <div class="col-sm-3 col-lg-2">
            <?php
            $tab_view['active_tab'] = "updates";
            echo view("settings/tabs", $tab_view);
            ?>
        </div>

        <div class="col-sm-9 col-lg-10">
            <div class="card">
                <div class="page-title clearfix">
                    <h4> <?php echo "App " . app_lang('updates'); ?></h4>
                    <div class="title-button-group">
                        <?php echo anchor("Updates/systeminfo",  "<i data-feather='package' class='icon-16 mr5'></i>" . "Php Info", array("class" => "btn btn-warning", "target" => "_blank")); ?>
                    </div>
                </div>

                <div id="app-update-container" class="card-body font-14">
                    <?php
                    echo "<p><strong>" . app_lang("current_version") . ": " . $current_version . "</strong></p>";
                    echo "<p>Updates are not available.</p>";
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>