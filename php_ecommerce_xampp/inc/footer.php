<footer class="text-center p-6 mt-8">
  <p class="text-sm">© <?= date('Y') ?> ร้านค้าออนไลน์</p>
</footer>
<script>
document.addEventListener('click', function(e){
  if(e.target.matches('.quick-view')){
    const id = e.target.dataset.id;
    fetch('product_quick.php?id='+id).then(r=>r.text()).then(html=>{
      const d = document.createElement('div');
      d.innerHTML = html;
      document.body.appendChild(d);
    });
  }
  if(e.target.matches('.modal-close')){
    e.target.closest('.modal').remove();
  }
});
</script>
</body>
</html>