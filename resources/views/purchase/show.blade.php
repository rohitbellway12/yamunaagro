<div class="modal-dialog modal-xl" role="document">
  <div class="modal-content">
  
    @include('purchase.partials.show_details')
    <div id="partialgrnModal" class="custom_newmodal_part2" style="display: none;">
      <div class="custom_newmodal-content_part2">
          <span class="custom_newmodal_close" onclick="closeModal();">&times;</span>
          <div>
              <div id="custommodalBody">
                  <!-- GRN details will be loaded here -->
                </div>
                <hr>
                         <div>
              
              </div>
            </div>
      </div>
  </div>
    <div class="modal-footer">
      @if(($remaining_grn_qty ?? 1) > 0.0001)
      <button type="button" class="tw-dw-btn tw-dw-btn-neutral tw-text-white no-print" onclick="openModal({{$purchase->id}});" style="background: green;">Convert To GRN</button>
      @else
      <span class="label label-success no-print" style="padding: 8px 12px; font-size: 12px; margin-right: 6px;">GRN Completed (100% Received)</span>
      @endif
      
      @can('purchase.show_print_option')
      <button type="button" class="tw-dw-btn tw-dw-btn-primary tw-text-white no-print" aria-label="Print" 
      onclick="$(this).closest('div.modal-content').printThis();"><i class="fa fa-print"></i> @lang( 'messages.print' )
      </button>
      @endcan
     
      
      
      <button type="button" class="tw-dw-btn tw-dw-btn-neutral tw-text-white no-print" data-dismiss="modal">@lang( 'messages.close' )</button>
    </div>
  </div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		var element = $('div.modal-xl');
		__currency_convert_recursively(element);
	});

  function openModal(grnId) {
            $.ajax({
                url: `{{ url('/purchases/grn/create_partial_grn') }}/${grnId}`,
                method: 'GET',
                success: function(response) {
                    $('#custommodalBody').html(response); // Load the GRN view into the modal
                    $('#partialgrnModal').show(); // Show the modal
                },
                error: function() {
                    alert('Failed to fetch purchase details.');
                }
            });
        }

        function closeModal() {
            $('#custommodalBody').html(''); // Clear the content of the modal
    $('#partialgrnModal').hide(); // Hide the modal
        }

        $(window).on('click', function(event) {
      if ($(event.target).is('#partialgrnModal')) {
          closeModal(); // Close modal if clicked outside
      }
  });
</script>

