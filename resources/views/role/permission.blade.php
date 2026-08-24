@extends('layout.main')
@section('content')
@if(session()->has('not_permitted'))
  <div class="alert alert-danger alert-dismissible text-center"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>{{ session()->get('not_permitted') }}</div>
@endif
<section class="forms">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center">
                        <h4>{{trans('file.Group Permission')}}</h4>
                    </div>
                    {!! Form::open(['route' => 'role.setPermission', 'method' => 'post']) !!}
                    <div class="card-body">
                    	<input type="hidden" name="role_id" value="{{$lims_role_data->id}}" />
						<div class="table-responsive">
						    <table class="table table-bordered permission-table">
						        <thead>
						        <tr>
						            <th colspan="5" class="text-center">{{$lims_role_data->name}} {{trans('file.Group Permission')}}</th>
						        </tr>
						        <tr>
						            <th rowspan="2" class="text-center">Module Name</th>
						            <th colspan="4" class="text-center">
						            	<div class="checkbox">
						            		<input type="checkbox" id="select_all">
						            		<label for="select_all">{{trans('file.Permissions')}}</label>
						            	</div>
						            </th>
						        </tr>
						        <tr>
						            <th class="text-center">{{trans('file.View')}}</th>
						            <th class="text-center">{{trans('file.add')}}</th>
						            <th class="text-center">{{trans('file.edit')}}</th>
						            <th class="text-center">{{trans('file.delete')}}</th>
						        </tr>
						        </thead>
						        <tbody>

                                <tr>
                                    <td>Votes</td>
                                    <td class="text-center">
                                        <div class="icheckbox_square-blue checked" aria-checked="false" aria-disabled="false">
                                            <div class="checkbox">
                                                @if(in_array("votes-index", $all_permission))
                                                    <input type="checkbox" value="1" id="votes-index" name="votes-index" checked />
                                                @else
                                                    <input type="checkbox" value="1" id="votes-index" name="votes-index">
                                                @endif
                                                <label for="votes-index"></label>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="icheckbox_square-blue checked" aria-checked="false" aria-disabled="false">
                                            <div class="checkbox">
                                                @if(in_array("votes-add", $all_permission))
                                                    <input type="checkbox" value="1" id="votes-add" name="votes-add" checked />
                                                @else
                                                    <input type="checkbox" value="1" id="votes-add" name="votes-add">
                                                @endif
                                                <label for="votes-add"></label>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false">
                                            <div class="checkbox">
                                                @if(in_array("votes-edit", $all_permission))
                                                    <input type="checkbox" value="1" id="votes-edit" name="votes-edit" checked>
                                                @else
                                                    <input type="checkbox" value="1" id="votes-edit" name="votes-edit">
                                                @endif
                                                <label for="votes-edit"></label>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false">
                                            <div class="checkbox">
                                                @if(in_array("votes-delete", $all_permission))
                                                    <input type="checkbox" value="1" id="votes-delete" name="votes-delete" checked>
                                                @else
                                                    <input type="checkbox" value="1" id="votes-delete" name="votes-delete">
                                                @endif
                                                <label for="votes-delete"></label>
                                            </div>
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td>Beyond Coin</td>
                                    <td class="text-center">
                                        <div class="icheckbox_square-blue checked" aria-checked="false" aria-disabled="false">
                                            <div class="checkbox">
                                                @if(in_array("coins-index", $all_permission))
                                                    <input type="checkbox" value="1" id="coins-index" name="coins-index" checked />
                                                @else
                                                    <input type="checkbox" value="1" id="coins-index" name="coins-index">
                                                @endif
                                                <label for="coins-index"></label>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="icheckbox_square-blue checked" aria-checked="false" aria-disabled="false">
                                            <div class="checkbox">
                                                @if(in_array("coins-add", $all_permission))
                                                    <input type="checkbox" value="1" id="coins-add" name="coins-add" checked />
                                                @else
                                                    <input type="checkbox" value="1" id="coins-add" name="coins-add">
                                                @endif
                                                <label for="coins-add"></label>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false">
                                            <div class="checkbox">
                                                @if(in_array("coins-edit", $all_permission))
                                                    <input type="checkbox" value="1" id="coins-edit" name="coins-edit" checked>
                                                @else
                                                    <input type="checkbox" value="1" id="coins-edit" name="coins-edit">
                                                @endif
                                                <label for="coins-edit"></label>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false">
                                            <div class="checkbox">
                                                @if(in_array("coins-delete", $all_permission))
                                                    <input type="checkbox" value="1" id="coins-delete" name="coins-delete" checked>
                                                @else
                                                    <input type="checkbox" value="1" id="coins-delete" name="coins-delete">
                                                @endif
                                                <label for="coins-delete"></label>
                                            </div>
                                        </div>
                                    </td>
                                </tr>

                                <tr>
						            <td>{{trans('file.Expense')}}</td>
						            <td class="text-center">
						                <div class="icheckbox_square-blue checked" aria-checked="false" aria-disabled="false">
							                <div class="checkbox">
								                @if(in_array("expenses-index", $all_permission))
								                <input type="checkbox" value="1" id="expenses-index" name="expenses-index" checked />
								                @else
								                <input type="checkbox" value="1" id="expenses-index" name="expenses-index">
								                @endif
								                <label for="expenses-index"></label>
								            </div>
						            	</div>
						            </td>
						            <td class="text-center">
						                <div class="icheckbox_square-blue checked" aria-checked="false" aria-disabled="false">
							                <div class="checkbox">
								                @if(in_array("expenses-add", $all_permission))
								                <input type="checkbox" value="1" id="expenses-add" name="expenses-add" checked />
								                @else
								                <input type="checkbox" value="1" id="expenses-add" name="expenses-add">
								                @endif
								                <label for="expenses-add"></label>
								            </div>
						            	</div>
						            </td>
						            <td class="text-center">
						                <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false">
							                <div class="checkbox">
								                @if(in_array("expenses-edit", $all_permission))
								                <input type="checkbox" value="1" id="expenses-edit" name="expenses-edit" checked>
								                @else
								                <input type="checkbox" value="1" id="expenses-edit" name="expenses-edit">
								                @endif
								                <label for="expenses-edit"></label>
								            </div>
						            	</div>
						            </td>
						            <td class="text-center">
						                <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false">
							                <div class="checkbox">
								                @if(in_array("expenses-delete", $all_permission))
								                <input type="checkbox" value="1" id="expenses-delete" name="expenses-delete" checked>
								                @else
								                <input type="checkbox" value="1" id="expenses-delete" name="expenses-delete">
								                @endif
								                <label for="expenses-delete"></label>
								            </div>
						            	</div>
						            </td>
						        </tr>

						        <tr>
						            <td>Contestants</td>
						            <td class="text-center">
						                <div class="icheckbox_square-blue checked" aria-checked="false" aria-disabled="false">
							                <div class="checkbox">
								                @if(in_array("employees-index", $all_permission))
								                <input type="checkbox" value="1" id="employees-index" name="employees-index" checked>
								                @else
								                <input type="checkbox" value="1" id="employees-index" name="employees-index">
								                @endif
								                <label for="employees-index"></label>
								            </div>
						            	</div>
						            </td>
						            <td class="text-center">
						                <div class="icheckbox_square-blue checked" aria-checked="false" aria-disabled="false">
							                <div class="checkbox">
								                @if(in_array("employees-add", $all_permission))
								                <input type="checkbox" value="1" id="employees-add" name="employees-add" checked>
								                @else
								                <input type="checkbox" value="1" id="employees-add" name="employees-add">
								                @endif
								                <label for="employees-add"></label>
								            </div>
						            	</div>
						            </td>
						            <td class="text-center">
						                <div class="icheckbox_square-blue checked" aria-checked="false" aria-disabled="false">
							                <div class="checkbox">
								                @if(in_array("employees-edit", $all_permission))
								                <input type="checkbox" value="1" id="employees-edit" name="employees-edit" checked>
								                @else
								                <input type="checkbox" value="1" id="employees-edit" name="employees-edit">
								                @endif
								                <label for="employees-edit"></label>
								            </div>
						            	</div>
						            </td>
						            <td class="text-center">
						                <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false">
							                <div class="checkbox">
								                @if(in_array("employees-delete", $all_permission))
								                <input type="checkbox" value="1" id="employees-delete" name="employees-delete" checked>
								                @else
								                <input type="checkbox" value="1" id="employees-delete" name="employees-delete">
								                @endif
								                <label for="employees-delete"></label>
								            </div>
						            	</div>
						            </td>
						        </tr>
						        <tr>
						            <td>{{trans('file.User')}}</td>
						            <td class="text-center">
						                <div class="icheckbox_square-blue checked" aria-checked="false" aria-disabled="false">
							                <div class="checkbox">
								                @if(in_array("users-index", $all_permission))
								                <input type="checkbox" value="1" id="users-index" name="users-index" checked>
								                @else
								                <input type="checkbox" value="1" id="users-index" name="users-index">
								                @endif
								                <label for="users-index"></label>
								            </div>
						            	</div>
						            </td>
						            <td class="text-center">
						                <div class="icheckbox_square-blue checked" aria-checked="false" aria-disabled="false">
							                <div class="checkbox">
								                @if(in_array("users-add", $all_permission))
								                <input type="checkbox" value="1" id="users-add" name="users-add" checked>
								                @else
								                <input type="checkbox" value="1" id="users-add" name="users-add">
								                @endif
								                <label for="users-add"></label>
								            </div>
						            	</div>
						            </td>
						            <td class="text-center">
						                <div class="icheckbox_square-blue checked" aria-checked="false" aria-disabled="false">
							                <div class="checkbox">
								                @if(in_array("users-edit", $all_permission))
								                <input type="checkbox" value="1" id="users-edit" name="users-edit" checked>
								                @else
								                <input type="checkbox" value="1" id="users-edit" name="users-edit">
								                @endif
								                <label for="users-edit"></label>
								            </div>
						            	</div>
						            </td>
						            <td class="text-center">
						                <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false">
							                <div class="checkbox">
								                @if(in_array("users-delete", $all_permission))
								                <input type="checkbox" value="1" id="users-delete" name="users-delete" checked>
								                @else
								                <input type="checkbox" value="1" id="users-delete" name="users-delete">
								                @endif
								                <label for="users-delete"></label>
								            </div>
						            	</div>
						            </td>
						        </tr>

                                <tr>
                                    <td>{{trans('file.Announcement')}}</td>
                                    <td class="text-center">
                                        <div class="icheckbox_square-blue checked" aria-checked="false" aria-disabled="false">
                                            <div class="checkbox">
                                                @if(in_array("announcement_index", $all_permission))
                                                    <input type="checkbox" value="1" id="announcement_index" name="announcement_index" checked>
                                                @else
                                                    <input type="checkbox" value="1" id="announcement_index" name="announcement_index">
                                                @endif
                                                <label for="announcement_index"></label>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="icheckbox_square-blue checked" aria-checked="false" aria-disabled="false">
                                            <div class="checkbox">
                                                @if(in_array("announcement_add", $all_permission))
                                                    <input type="checkbox" value="1" id="announcement_add" name="announcement_add" checked>
                                                @else
                                                    <input type="checkbox" value="1" id="announcement_add" name="announcement_add">
                                                @endif
                                                <label for="announcement_add"></label>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="icheckbox_square-blue checked" aria-checked="false" aria-disabled="false">
                                            <div class="checkbox">
                                                @if(in_array("announcement_edit", $all_permission))
                                                    <input type="checkbox" value="1" id="announcement_edit" name="announcement_edit" checked>
                                                @else
                                                    <input type="checkbox" value="1" id="announcement_edit" name="announcement_edit">
                                                @endif
                                                <label for="announcement_edit"></label>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false">
                                            <div class="checkbox">
                                                @if(in_array("announcement_delete", $all_permission))
                                                    <input type="checkbox" value="1" id="announcement_delete" name="announcement_delete" checked>
                                                @else
                                                    <input type="checkbox" value="1" id="announcement_delete" name="announcement_delete">
                                                @endif
                                                <label for="announcement_delete"></label>
                                            </div>
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td>{{trans('file.Points')}}</td>
                                    <td class="text-center">
                                        <div class="icheckbox_square-blue checked" aria-checked="false" aria-disabled="false">
                                            <div class="checkbox">
                                                @if(in_array("points_index", $all_permission))
                                                    <input type="checkbox" value="1" id="points_index" name="points_index" checked>
                                                @else
                                                    <input type="checkbox" value="1" id="points_index" name="points_index">
                                                @endif
                                                <label for="points_index"></label>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="icheckbox_square-blue checked" aria-checked="false" aria-disabled="false">
                                            <div class="checkbox">
                                                @if(in_array("points_add", $all_permission))
                                                    <input type="checkbox" value="1" id="points_add" name="points_add" checked>
                                                @else
                                                    <input type="checkbox" value="1" id="points_add" name="points_add">
                                                @endif
                                                <label for="points_add"></label>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="icheckbox_square-blue checked" aria-checked="false" aria-disabled="false">
                                            <div class="checkbox">
                                                @if(in_array("points_edit", $all_permission))
                                                    <input type="checkbox" value="1" id="points_edit" name="points_edit" checked>
                                                @else
                                                    <input type="checkbox" value="1" id="points_edit" name="points_edit">
                                                @endif
                                                <label for="points_edit"></label>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false">
                                            <div class="checkbox">
                                                @if(in_array("points_delete", $all_permission))
                                                    <input type="checkbox" value="1" id="points_delete" name="points_delete" checked>
                                                @else
                                                    <input type="checkbox" value="1" id="points_delete" name="points_delete">
                                                @endif
                                                <label for="points_delete"></label>
                                            </div>
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td>{{trans('file.Ambassador Points')}}</td>
                                    <td class="text-center">
                                        <div class="icheckbox_square-blue checked" aria-checked="false" aria-disabled="false">
                                            <div class="checkbox">
                                                @if(in_array("ambassador_point_index", $all_permission))
                                                    <input type="checkbox" value="1" id="ambassador_point_index" name="ambassador_point_index" checked>
                                                @else
                                                    <input type="checkbox" value="1" id="ambassador_point_index" name="ambassador_point_index">
                                                @endif
                                                <label for="ambassador_point_index"></label>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="icheckbox_square-blue checked" aria-checked="false" aria-disabled="false">
                                            <div class="checkbox">
                                                @if(in_array("ambassador_point_add", $all_permission))
                                                    <input type="checkbox" value="1" id="ambassador_point_add" name="ambassador_point_add" checked>
                                                @else
                                                    <input type="checkbox" value="1" id="ambassador_point_add" name="ambassador_point_add">
                                                @endif
                                                <label for="ambassador_point_add"></label>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="icheckbox_square-blue checked" aria-checked="false" aria-disabled="false">
                                            <div class="checkbox">
                                                @if(in_array("ambassador_point_edit", $all_permission))
                                                    <input type="checkbox" value="1" id="ambassador_point_edit" name="ambassador_point_edit" checked>
                                                @else
                                                    <input type="checkbox" value="1" id="ambassador_point_edit" name="ambassador_point_edit">
                                                @endif
                                                <label for="ambassador_point_edit"></label>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false">
                                            <div class="checkbox">
                                                @if(in_array("ambassador_point_delete", $all_permission))
                                                    <input type="checkbox" value="1" id="ambassador_point_delete" name="ambassador_point_delete" checked>
                                                @else
                                                    <input type="checkbox" value="1" id="ambassador_point_delete" name="ambassador_point_delete">
                                                @endif
                                                <label for="ambassador_point_delete"></label>
                                            </div>
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td>{{trans('file.Character Points')}}</td>
                                    <td class="text-center">
                                        <div class="icheckbox_square-blue checked" aria-checked="false" aria-disabled="false">
                                            <div class="checkbox">
                                                @if(in_array("character_point_index", $all_permission))
                                                    <input type="checkbox" value="1" id="character_point_index" name="character_point_index" checked>
                                                @else
                                                    <input type="checkbox" value="1" id="character_point_index" name="character_point_index">
                                                @endif
                                                <label for="character_point_index"></label>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="icheckbox_square-blue checked" aria-checked="false" aria-disabled="false">
                                            <div class="checkbox">
                                                @if(in_array("character_point_add", $all_permission))
                                                    <input type="checkbox" value="1" id="character_point_add" name="character_point_add" checked>
                                                @else
                                                    <input type="checkbox" value="1" id="character_point_add" name="character_point_add">
                                                @endif
                                                <label for="character_point_add"></label>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="icheckbox_square-blue checked" aria-checked="false" aria-disabled="false">
                                            <div class="checkbox">
                                                @if(in_array("character_point_edit", $all_permission))
                                                    <input type="checkbox" value="1" id="character_point_edit" name="character_point_edit" checked>
                                                @else
                                                    <input type="checkbox" value="1" id="character_point_edit" name="character_point_edit">
                                                @endif
                                                <label for="character_point_edit"></label>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="icheckbox_square-blue" aria-checked="false" aria-disabled="false">
                                            <div class="checkbox">
                                                @if(in_array("character_point_delete", $all_permission))
                                                    <input type="checkbox" value="1" id="character_point_delete" name="character_point_delete" checked>
                                                @else
                                                    <input type="checkbox" value="1" id="character_point_delete" name="character_point_delete">
                                                @endif
                                                <label for="character_point_delete"></label>
                                            </div>
                                        </div>
                                    </td>
                                </tr>

						        <tr>
						            <td>{{trans('file.Accounting')}}</td>
						            <td class="report-permissions" colspan="5">
						            	<span>
						                    <div aria-checked="false" aria-disabled="false">
								                <div class="checkbox">
							                    	@if(in_array("account-index", $all_permission))
							                    	<input type="checkbox" value="1" id="account-index" name="account-index" checked>
							                    	@else
							                    	<input type="checkbox" value="1" id="account-index" name="account-index">
							                    	@endif
								                    <label for="account-index" class="padding05">{{trans('file.Account')}} &nbsp;&nbsp;</label>
								                </div>
								            </div>
						                </span>
                                        <span>
						                    <div aria-checked="false" aria-disabled="false">
								                <div class="checkbox">
							                    	@if(in_array("department", $all_permission))
                                                        <input type="checkbox" value="1" id="department" name="department" checked>
                                                    @else
                                                        <input type="checkbox" value="1" id="department" name="department">
                                                    @endif
								                    <label for="department" class="padding05">{{trans('file.Department')}} &nbsp;&nbsp;</label>
								                </div>
								            </div>
						                </span>
						            </td>
						        </tr>
						        <tr>
						            <td>{{trans('file.Reports')}}</td>
						            <td class="report-permissions" colspan="5">
						            	<span>
						                    <div aria-checked="false" aria-disabled="false">
								                <div class="checkbox">
							                    	@if(in_array("vote-report", $all_permission))
							                    	<input type="checkbox" value="1" id="vote-report" name="vote-report" checked>
							                    	@else
							                    	<input type="checkbox" value="1" id="vote-report" name="vote-report">
							                    	@endif
								                    <label for="vote-report" class="padding05">Voting Rport &nbsp;&nbsp;</label>
								                </div>
								            </div>
						                </span>

						            </td>
						        </tr>
						        <tr>
						            <td>{{trans('file.settings')}}</td>
						            <td class="report-permissions" colspan="5">
						            	<span>
						                    <div aria-checked="false" aria-disabled="false">
								                <div class="checkbox">
							                    	@if(in_array("dashboard", $all_permission))
                                                        <input type="checkbox" value="1" id="dashboard" name="dashboard" checked>
                                                    @else
                                                        <input type="checkbox" value="1" id="dashboard" name="dashboard">
                                                    @endif
								                    <label for="dashboard" class="padding05">{{trans('file.dashboard')}} &nbsp;&nbsp;</label>
								                </div>
								            </div>
						                </span>
                                        <span>
						                    <div aria-checked="false" aria-disabled="false">
								                <div class="checkbox">
							                    	@if(in_array("send_notification", $all_permission))
							                    	<input type="checkbox" value="1" id="send_notification" name="send_notification" checked>
							                    	@else
							                    	<input type="checkbox" value="1" id="send_notification" name="send_notification">
							                    	@endif
								                    <label for="send_notification" class="padding05">{{trans('file.Send Notification')}} &nbsp;&nbsp;</label>
								                </div>
								            </div>
						                </span>
						            	<span>
								            <div aria-checked="false" aria-disabled="false">
								                <div class="checkbox">
							                    	@if(in_array("currency", $all_permission))
							                    	<input type="checkbox" value="1" id="currency" name="currency" checked>
							                    	@else
							                    	<input type="checkbox" value="1" id="currency" name="currency">
							                    	@endif
								                    <label for="currency" class="padding05">{{trans('file.Currency')}} &nbsp;&nbsp;</label>
								                </div>
								            </div>
						                </span>
						            	<span>
						                    <div aria-checked="false" aria-disabled="false">
								                <div class="checkbox">
							                    	@if(in_array("general_setting", $all_permission))
							                    	<input type="checkbox" value="1" id="general_setting" name="general_setting" checked>
							                    	@else
							                    	<input type="checkbox" value="1" id="general_setting" name="general_setting">
							                    	@endif
								                    <label for="general_setting" class="padding05">{{trans('file.General Setting')}} &nbsp;&nbsp;</label>
								                </div>
								            </div>
						                </span>
                                        <span>
						                    <div aria-checked="false" aria-disabled="false">
								                <div class="checkbox">
							                    	@if(in_array("see-votes", $all_permission))
                                                        <input type="checkbox" value="1" id="see-votes" name="see-votes" checked>
                                                    @else
                                                        <input type="checkbox" value="1" id="see-votes" name="see-votes">
                                                    @endif
								                    <label for="see-votes" class="padding05">Anyone can See Votes &nbsp;&nbsp;</label>
								                </div>
								            </div>
						                </span>
                                        <span>
						                    <div aria-checked="false" aria-disabled="false">
								                <div class="checkbox">
							                    	@if(in_array("scan-ticket", $all_permission))
                                                        <input type="checkbox" value="1" id="scan-ticket" name="scan-ticket" checked>
                                                    @else
                                                        <input type="checkbox" value="1" id="scan-ticket" name="scan-ticket">
                                                    @endif
								                    <label for="scan-ticket" class="padding05">Scan Ticket &nbsp;&nbsp;</label>
								                </div>
								            </div>
						                </span>
                                        <span>
						                    <div aria-checked="false" aria-disabled="false">
								                <div class="checkbox">
							                    	@if(in_array("contestant_ranking", $all_permission))
                                                        <input type="checkbox" value="1" id="contestant_ranking" name="contestant_ranking" checked>
                                                    @else
                                                        <input type="checkbox" value="1" id="contestant_ranking" name="contestant_ranking">
                                                    @endif
								                    <label for="contestant_ranking" class="padding05">Contestant Ranking &nbsp;&nbsp;</label>
								                </div>
								            </div>
						                </span>
                                        <span>
						                    <div aria-checked="false" aria-disabled="false">
								                <div class="checkbox">
							                    	@if(in_array("grading_setting", $all_permission))
                                                        <input type="checkbox" value="1" id="grading_setting" name="grading_setting" checked>
                                                    @else
                                                        <input type="checkbox" value="1" id="grading_setting" name="grading_setting">
                                                    @endif
								                    <label for="grading_setting" class="padding05">Grading Setting &nbsp;&nbsp;</label>
								                </div>
								            </div>
						                </span>
                                        <span>
						                    <div aria-checked="false" aria-disabled="false">
								                <div class="checkbox">
							                    	@if(in_array("eliminated_candidate", $all_permission))
                                                        <input type="checkbox" value="1" id="eliminated_candidate" name="eliminated_candidate" checked>
                                                    @else
                                                        <input type="checkbox" value="1" id="eliminated_candidate" name="eliminated_candidate">
                                                    @endif
								                    <label for="eliminated_candidate" class="padding05">Eliminated Contestant &nbsp;&nbsp;</label>
								                </div>
								            </div>
						                </span>
                                        <span>
						                    <div aria-checked="false" aria-disabled="false">
								                <div class="checkbox">
							                    	@if(in_array("qualified_candidate", $all_permission))
                                                        <input type="checkbox" value="1" id="qualified_candidate" name="qualified_candidate" checked>
                                                    @else
                                                        <input type="checkbox" value="1" id="qualified_candidate" name="qualified_candidate">
                                                    @endif
								                    <label for="qualified_candidate" class="padding05">Qualified Contestant &nbsp;&nbsp;</label>
								                </div>
								            </div>
						                </span>
{{--						                <span>--}}
{{--						                    <div aria-checked="false" aria-disabled="false">--}}
{{--								                <div class="checkbox">--}}
{{--							                    	@if(in_array("sms_setting", $all_permission))--}}
{{--							                    	<input type="checkbox" value="1" id="sms_setting" name="sms_setting" checked>--}}
{{--							                    	@else--}}
{{--							                    	<input type="checkbox" value="1" id="sms_setting" name="sms_setting">--}}
{{--							                    	@endif--}}
{{--								                    <label for="sms_setting" class="padding05">{{trans('file.SMS Setting')}} &nbsp;&nbsp;</label>--}}
{{--								                </div>--}}
{{--								            </div>--}}
{{--						                </span>--}}
{{--						                <span>--}}
{{--						                    <div aria-checked="false" aria-disabled="false">--}}
{{--								                <div class="checkbox">--}}
{{--							                    	@if(in_array("create_sms", $all_permission))--}}
{{--							                    	<input type="checkbox" value="1" id="create_sms" name="create_sms" checked>--}}
{{--							                    	@else--}}
{{--							                    	<input type="checkbox" value="1" id="create_sms" name="create_sms">--}}
{{--							                    	@endif--}}
{{--								                    <label for="create_sms" class="padding05">{{trans('file.Create SMS')}} &nbsp;&nbsp;</label>--}}
{{--								                </div>--}}
{{--								            </div>--}}
{{--						                </span>--}}
						            </td>
						        </tr>
						        </tbody>
						    </table>
						</div>
						<div class="form-group">
	                        <input type="submit" value="{{trans('file.submit')}}" class="btn btn-primary">
	                    </div>
                    </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
</section>

<script type="text/javascript">

	$("ul#setting").siblings('a').attr('aria-expanded','true');
    $("ul#setting").addClass("show");
    $("ul#setting #role-menu").addClass("active");

	$("#select_all").on( "change", function() {
	    if ($(this).is(':checked')) {
	        $("tbody input[type='checkbox']").prop('checked', true);
	    }
	    else {
	        $("tbody input[type='checkbox']").prop('checked', false);
	    }
	});
</script>
@endsection
