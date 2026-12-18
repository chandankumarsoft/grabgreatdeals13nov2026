<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Product Reels: <?php echo esc($product->pro_title); ?></h1>
            <a class="btn btn-default" href="<?php echo esc(base_url('admin/edit-product?pro_id=' . (int) $product->pro_id)); ?>">Back to Product</a>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <?php if (! empty($form_data_error)) { ?>
                <div class="alert alert-danger"><?php echo esc($form_data_error); ?></div>
            <?php } ?>
            <?php if ($this->session->flashdata('flsh_msg')) { ?>
                <div class="alert alert-success"><?php echo esc($this->session->flashdata('flsh_msg')); ?></div>
            <?php } ?>
            <div class="panel panel-default">
                <div class="panel-heading">Upload Reels</div>
                <div class="panel-body">
                    <p>Select one or more MP4 or WebM video files. Each file may be up to 200 MB.</p>
                    <form method="post" action="<?php echo esc(base_url('admin/product-reels/' . (int) $product->pro_id)); ?>" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <div class="form-group">
                            <label for="product-reels">Reel videos</label>
                            <input id="product-reels" class="form-control" type="file" name="reels[]" accept="video/mp4,video/webm,.mp4,.webm" multiple required>
                        </div>
                        <button class="btn btn-primary" type="submit">Upload Reels</button>
                    </form>
                </div>
            </div>
            <div class="panel panel-default">
                <div class="panel-heading">Current Reels (<?php echo count($reels); ?>)</div>
                <div class="panel-body">
                    <?php if ($reels === []) { ?>
                        <p>No reels have been added to this product.</p>
                    <?php } else { ?>
                        <div class="row">
                            <?php foreach ($reels as $reel) {
                                $extension = strtolower(pathinfo($reel->video_name, PATHINFO_EXTENSION));
                                $mimeType = $extension === 'webm' ? 'video/webm' : 'video/mp4';
                            ?>
                                <div class="col-xs-12 col-sm-6 col-md-4">
                                    <div class="panel panel-default">
                                        <div class="panel-body">
                                            <video controls playsinline preload="metadata" style="width: 100%; max-height: 480px; background: #000;">
                                                <source src="<?php echo esc(base_url('video/reels/' . rawurlencode($reel->video_name))); ?>" type="<?php echo esc($mimeType); ?>">
                                            </video>
                                            <p><?php echo esc($reel->video_name); ?></p>
                                            <form method="post" action="<?php echo esc(base_url('admin/delete-product-reel/' . (int) $reel->product_reel_id)); ?>" onsubmit="return confirm('Delete this reel?');">
                                                <?php echo csrf_field(); ?>
                                                <button class="btn btn-danger" type="submit">Delete Reel</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
