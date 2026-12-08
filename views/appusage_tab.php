<p>
<table class="appusage table table-striped table-bordered">
  <thead>
    <tr>
      <th data-i18n="appusage.appname"></th>
      <th data-i18n="appusage.event"></th>
      <th data-i18n="appusage.lastevent"></th>
      <th data-i18n="appusage.count"></th>
      <th data-i18n="version"></th>
      <th data-i18n="path"></th>
      <th data-i18n="bundle_id"></th>
    </tr>
  </thead>
  <tbody>
  <?php $appusageitemobj = new Appusage_model(); ?>
  <?php foreach($appusageitemobj->retrieveMany('serial_number=?', array($serial_number)) as $item): ?>
  <?php $name_url=url('module/inventory/items/'. rawurlencode($item->app_name)); ?>
    <tr>
      <td><a href='<?php echo htmlspecialchars($name_url, ENT_QUOTES, 'UTF-8'); ?>'><?php echo htmlspecialchars($item->app_name, ENT_QUOTES, 'UTF-8'); ?></a></td>
      <td><?php echo htmlspecialchars(str_replace(array('quit','launch','activate'), array('Quit','Launch','Activation'), $item->event), ENT_QUOTES, 'UTF-8'); ?></td>
      <td><?php echo htmlspecialchars($item->last_time, ENT_QUOTES, 'UTF-8'); ?></td>
      <td><?php echo htmlspecialchars($item->number_times, ENT_QUOTES, 'UTF-8'); ?></td>
      <td><?php echo htmlspecialchars($item->app_version, ENT_QUOTES, 'UTF-8'); ?></td>
      <td><?php echo htmlspecialchars($item->app_path, ENT_QUOTES, 'UTF-8'); ?></td>
      <td><?php echo htmlspecialchars($item->bundle_id, ENT_QUOTES, 'UTF-8'); ?></td>
    </tr>
  <?php endforeach; ?>  </tbody>
</table>

<script>
  $(document).on('appReady', function(e, lang) {
  // Initialize datatables
    $('.appusage').dataTable({
        "bServerSide": false,
        "aaSorting": [[0,'asc']]
    });
  });
</script>
