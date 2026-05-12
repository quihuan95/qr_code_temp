<?php
class AdminCheckinController extends Louis_Controller_Action
{
    public function init()
    {
        parent::init();

        /*
			  $this->_rec = new Model_Events();
			 $this->view->headScript()->appendFile('/public/js/jquery-1.7.1.min.js');
             $this->view->headScript()->appendFile('/public/js/jQuery.print.js');
			 */
    }

    public function indexAction()
    {
        /*
			$result = $this->_rec->get_details();
			$this->view->products = $result;
			*/
    }

    public function appAction() {}

    public function checkinautoAction()
    {
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();
        $params = $this->_request->getParams();
        $mathe = $params['txtMatheEdit'];
        $events_id = $this->session->event['id'];
        $options = array();
        $options = array(
            'print' => '1',
            'fk_event' => $events_id
        );
        $mdlInvitee = new Model_Invitee();
        $invitee = $mdlInvitee->get_one_where($options);

        // Zend_Debug::dump($mathe);
        // die;
        if ($invitee != null) {
            $data = array(
                'print' => '2'
            );

            $id = $mdlInvitee->update_where(
                $data,
                array('id' => $invitee['id'])
            );
            if ($id) {
                $og = strtolower($invitee->organization);
                $fullname_low = strtolower($invitee->fullname);

                $html = '';
                $html .= '<h1 style="text-align: center;color: #337ab7;">' . $invitee->fullname . '</h1>
            <table style="width: 98%;margin: 0 auto;background-color: #ffffff;border-radius: 5px;">
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Name </td>
                    <td style="text-align: left;vertical-align: middle;">' . $invitee->fullname . '</td>
                </tr>
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Phone </td>
                    <td style="text-align: left;vertical-align: middle;">' . $invitee->phone . '</td>
                </tr>
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Email </td>
                    <td style="text-align: left;vertical-align: middle;">' . $invitee->email . '</td>
                </tr>
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Address </td>
                    <td style="text-align: left;vertical-align: middle;">' . $invitee->address . '</td>
                </tr>
                <tr>
                    <td style="text-align: left;vertical-align: middle;width: 20%;">Ticket Code </td>
                    <td style="text-align: left;vertical-align: middle;">' . $invitee->code . '</td>
                </tr>
                <tr>
                    <td colspan="2" style="padding: 0px!important;">
                        <div class="manual-code">
                        ' . $invitee->code . '
                        </div>
                    </td>
                </tr>
                <tr>
                   <td colspan="2" style="vertical-align: middle;">
                       <div id="print_card" style="display: none;">
                       <table border="0" style="width: 100%;" cellpadding="0">
<tr>
<td style="text-align: center;vertical-align: middle;">
<p style="text-align:center;padding:0px !important;margin:0px !important;font-size: 9px;margin-left: -5px !important;margin-right: -5px !important;"><b>' . $invitee->title . ' ' . strtoupper($fullname_low) . '</b></p>
                        <p style="text-align:center;padding:0px !important;margin:0px !important;font-size: 8px;margin-left: 5px !important;margin-right: 5px !important;">' . strtoupper($og) . '</p>
</td>
</tr>                       
</table>
                        </div>
                   </td>
                </tr>
            </table>
                <p style="text-align: center;margin-top: 35px;">
                    <a href="javascript:void(0);" onclick="fnCheckinDB(' . $invitee->id . ')" data-toggle="modal" data-target="#defaultModal"  class="btn btn-info manual-btnsearch">Check-in</a>
                    <a href="javascript:void(0);" onclick="fnPrint()" class="btn btn-danger manual-btnsearch"><i class="fa fa-print" aria-hidden="true"></i> Print</a>
                </p>
                <p style="margin-bottom: 95px;">&nbsp;</p>';


                echo $html;
            }
        } else {
            echo '0';
        }
    }
    public function checkinqrcodeAction()
    {
        /*
        $result = $this->_rec->get_details();
        $this->view->products = $result;
        */
        $this->_helper->viewRenderer->setNoRender(true);
        $this->_helper->layout->disableLayout();
        $params = $this->_request->getParams();
        //Zend_Debug::dump($params);
        // die;
        echo "{\"errCode\":0, \"contactMsg\":\"Hello\"}";
        exit;
    }
}
