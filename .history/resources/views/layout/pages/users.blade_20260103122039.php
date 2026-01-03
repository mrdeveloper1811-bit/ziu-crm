<label class="form-label">Role <span class="text-danger">*</span></label>
                        <select class="form-select" name="role" required>
                            @if(session('admin_role') === 'super_admin')
                                <option value="admin">Admin</option>
                            @elseif(session('admin_role') === 'admin')
                                <option value="telecaller">Telecaller</option>
                            @endif
                        </select>
                    </div>
=======
                    <div class="mb-3">
                        <label class="form-label">Role <span class="text-danger">*</span></label>
                        <select class="form-select" name="role" required>
                            @if(session('admin_role') === 'super_admin')
                                <option value="admin">Admin</option>
                            @elseif(session('admin_role') === 'admin')
                                <option value="telecaller">Telecaller</option>
                            @endif
                        </select>
                    </div>
