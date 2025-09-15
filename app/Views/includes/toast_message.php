<script>
    $(document).ready(function ($) {
        <?php if (session()->getFlashdata('success_message')) : ?>
            toastr.success("<?= session()->getFlashdata('success_message') ?>");
        <?php endif; ?>

        <?php if (session()->getFlashdata('error_message')) : ?>
            toastr.error("<?= session()->getFlashdata('error_message') ?>");
        <?php endif; ?>

        <?php if (session()->getFlashdata('warning_message')) : ?>
            toastr.warning("<?= session()->getFlashdata('warning_message') ?>");
        <?php endif; ?>

        <?php if (session()->getFlashdata('info_message')) : ?>
            toastr.info("<?= session()->getFlashdata('info_message') ?>");
        <?php endif; ?>
    });
</script>
