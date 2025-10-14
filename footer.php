<script>
const version = "20251014";
if (localStorage.getItem("siteVersion") !== version) {
  localStorage.setItem("siteVersion", version);
  location.reload(true);
}
</script>
