<div class="border-bg"></div>          
<div class="fiyopeo">
    <div class="fiyopeo-inner">
        <div class="imgdiv">
            <img src="<?= base_url('images/imgo_footer.jpg'); ?>" width="217" height="153" alt="footer_logo"/>
        </div>
        <div class="imgcontant">
            <h2><?= lang('App.Find_your_leagues'); ?></h2>
            <p style="width:48%;"><?= lang('App.Starting_a_League'); ?></p>
            <?php if(session()->get('u_id')): ?>
                <p>
                    <a href="<?= base_url('create-league'); ?>">
                        <input type="button" class="btn btn-green" value="<?= lang('App.Create_a_League'); ?>">
                    </a>
                    <a href="<?= base_url('create-team'); ?>">
                        <input type="button" class="btn btn-green" value="<?= lang('App.Create_a_Team'); ?>">
                    </a>
                </p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->include('includes/footer_js') ?>
</body>
</html>
