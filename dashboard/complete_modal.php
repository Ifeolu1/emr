
    <!-- Complete Lab Modal -->
<div class="modal fade" id="complete_lab_modal">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    <i class="ti ti-check-circle me-2 text-success"></i>Complete Lab Test
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="complete_lab_form" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="lab_id" id="complete_lab_id">

                    <!-- Summary strip -->
                    <div class="p-3 bg-light rounded mb-3 border">
                        <div class="row g-2">
                            <div class="col-sm-4">
                                <small class="text-muted d-block">Patient</small>
                                <p class="fw-semibold mb-0 fs-14" id="complete_lab_patient"></p>
                            </div>
                            <div class="col-sm-4">
                                <small class="text-muted d-block">UIN</small>
                                <p class="fw-semibold mb-0 fs-14" id="complete_lab_uin"></p>
                            </div>
                            <div class="col-sm-4">
                                <small class="text-muted d-block">Test</small>
                                <p class="fw-semibold mb-0 fs-14 text-primary" id="complete_lab_test"></p>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Completion Date <span class="text-danger">*</span>
                        </label>
                        <input type="date" name="completed_date" class="form-control" required
                               value="<?php echo date('Y-m-d'); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Result Notes / Findings</label>
                        <textarea name="result_notes" class="form-control" rows="4"
                                  placeholder="Enter test findings, observations or notes..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Upload Result File
                            <span class="text-muted fs-12 fw-normal">(PDF, JPG, PNG — Max 5MB)</span>
                        </label>
                        <input type="file" name="result_file" class="form-control"
                               accept=".pdf,.jpg,.jpeg,.png">
                        <small class="text-muted">Leave empty if no file to attach</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-white" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="ti ti-check me-1"></i>Submit & Mark Completed
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>