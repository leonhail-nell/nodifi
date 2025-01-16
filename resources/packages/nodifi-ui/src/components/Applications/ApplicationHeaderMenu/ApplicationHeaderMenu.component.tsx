import { Modal } from '@/constants';
import {
  useApplication,
  useFeatureAccess,
  useModal,
  usePrintApplication,
  usePrintIndividualApplication,
} from '@/hooks';
import { EnablementEnumsComplianceDocumentType, NodifiEnumApplicantType } from '@/types/enums';
import BugReportOutlined from '@mui/icons-material/BugReportOutlined';
import DescriptionOutlined from '@mui/icons-material/DescriptionOutlined';
import PrintOutlined from '@mui/icons-material/PrintOutlined';
import SwapHoriz from '@mui/icons-material/SwapHoriz';
import { CircularProgress, ListItemIcon, ListItemText, Menu, MenuItem } from '@mui/material';
import { MouseEvent, useCallback } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { ChangeApplicationStatusDialog } from '../ChangeApplicationStatusDialog';
import { ChangeApplicationTypeDialog } from '../ChangeApplicationTypeDialog';
import { ConfigurePrintApplicationForBusinessApplicant } from '../ConfigurePrintApplicationForBusinessApplicantDialog';
import { SendFactFindDialog } from '../SendFactFindDialog';
import { SendPrivacyPolicyAndCreditGuideDialog } from '../SendPrivacyPolicyAndCreditGuideDialog';

export const ApplicationHeaderMenu = ({
  anchor,
  handleClose,
}: {
  anchor: HTMLElement | null;
  handleClose: (e: MouseEvent<HTMLElement>) => void;
}) => {
  const { application } = useParams();
  const { data: applicationData } = useApplication(application);
  const { mutateAsync: printApplication, isLoading: isGeneratingPdf } = usePrintApplication(application);
  const { mutateAsync: printIndividualApplication, isLoading: isPrintingIndividualPdf } =
    usePrintIndividualApplication(application);
  const [openChangeApplicationType, , isChangeApplicationTypeOpen] = useModal(Modal.ChangeApplicationTypeDialog);
  const [openFactFind] = useModal(Modal.SendFactFindDialog);
  const [openPrivacyPolicyAndCreditGuide] = useModal(Modal.SendPrivacyPolicyAndCreditGuideDialog);
  const [openBugFeedbackDialog] = useModal(Modal.BugFeedbackDialog);
  const [openConfigurePrintApplicationPdfForBusinessApplicantDialog] = useModal(
    Modal.ConfigurePrintApplicationForBusinessApplicantDialog
  );

  const { isAccessible } = useFeatureAccess();
  const navigate = useNavigate();

  const handleNewPrintApplication = useCallback(
    async (e: MouseEvent<HTMLElement>) => {
      if (applicationData?.applicantType === NodifiEnumApplicantType.Business) {
        openConfigurePrintApplicationPdfForBusinessApplicantDialog();
      } else {
        const { uri } = await printIndividualApplication();
        window.open(uri, '_blank');
      }
      handleClose(e);
    },
    [
      applicationData,
      handleClose,
      openConfigurePrintApplicationPdfForBusinessApplicantDialog,
      printIndividualApplication,
    ]
  );

  const handlePrintApplication = useCallback(
    async (e: MouseEvent<HTMLElement>) => {
      const { uri } = await printApplication();
      window.open(uri, '_blank');
      handleClose(e);
    },
    [printApplication, handleClose]
  );

  const handleChangeApplicationType = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      openChangeApplicationType();
      handleClose(e);
    },
    [openChangeApplicationType, handleClose]
  );

  const handleOpenBugFeedbackDialog = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      openBugFeedbackDialog();
      handleClose(e);
    },
    [openBugFeedbackDialog, handleClose]
  );

  const handleSendFactFind = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      openFactFind();
      handleClose(e);
    },
    [openFactFind, handleClose]
  );

  const handleSendPrivacyAndCreditGuide = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      openPrivacyPolicyAndCreditGuide();
      handleClose(e);
    },
    [openPrivacyPolicyAndCreditGuide, handleClose]
  );

  const handleGenerateCpdd = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      navigate('./cpdd');
      handleClose(e);
    },
    [navigate, handleClose]
  );

  const handleSendBid = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      navigate('./bid');
      handleClose(e);
    },
    [navigate, handleClose]
  );

  return (
    <>
      <Menu
        anchorEl={anchor}
        open={Boolean(anchor)}
        onClose={handleClose}
        slotProps={{
          paper: {
            sx: {
              minWidth: 260,
            },
          },
        }}
      >
        <MenuItem onClick={handleSendFactFind}>
          <ListItemIcon>
            <DescriptionOutlined />
          </ListItemIcon>
          <ListItemText>Send Fact Find</ListItemText>
        </MenuItem>
        <MenuItem onClick={handleSendPrivacyAndCreditGuide}>
          <ListItemIcon>
            <DescriptionOutlined />
          </ListItemIcon>
          <ListItemText>{applicationData?.isCommercial ? 'Send Privacy' : 'Send Privacy and CG&Q'}</ListItemText>
        </MenuItem>
        {isAccessible('enablementV2') &&
          applicationData?.complianceDocumentType === EnablementEnumsComplianceDocumentType.Cpdd && (
            <MenuItem onClick={handleGenerateCpdd}>
              <ListItemIcon>
                <DescriptionOutlined />
              </ListItemIcon>
              <ListItemText>Generate CPD Document</ListItemText>
            </MenuItem>
          )}
        {isAccessible('enablementV2') &&
          applicationData?.complianceDocumentType === EnablementEnumsComplianceDocumentType.Bid && (
            <MenuItem onClick={handleSendBid}>
              <ListItemIcon>
                <DescriptionOutlined />
              </ListItemIcon>
              <ListItemText>Send BID Document</ListItemText>
            </MenuItem>
          )}
        <MenuItem onClick={handlePrintApplication} disabled={isGeneratingPdf}>
          <ListItemIcon>
            {isGeneratingPdf ? <CircularProgress size={24} sx={{ ml: 0.2 }} /> : <PrintOutlined />}
          </ListItemIcon>
          <ListItemText>Print Application</ListItemText>
        </MenuItem>
        <MenuItem onClick={handleNewPrintApplication} divider disabled={isPrintingIndividualPdf}>
          <ListItemIcon>
            {isPrintingIndividualPdf ? <CircularProgress size={24} sx={{ ml: 0.2 }} /> : <PrintOutlined />}
          </ListItemIcon>
          <ListItemText>Print Application - New</ListItemText>
        </MenuItem>
        <MenuItem onClick={handleChangeApplicationType}>
          <ListItemIcon>
            <SwapHoriz />
          </ListItemIcon>
          <ListItemText>Change Application Type</ListItemText>
        </MenuItem>
        <MenuItem onClick={handleOpenBugFeedbackDialog}>
          <ListItemIcon>
            <BugReportOutlined color={'info'} />
          </ListItemIcon>
          <ListItemText
            sx={{
              '& .MuiListItemText-primary': {
                color: (theme) => theme.palette.info.main,
              },
            }}
          >
            Bugs and Feedback
          </ListItemText>
        </MenuItem>
      </Menu>

      <ChangeApplicationTypeDialog open={isChangeApplicationTypeOpen} />
      <ChangeApplicationStatusDialog />
      <SendFactFindDialog application={application} />
      <SendPrivacyPolicyAndCreditGuideDialog application={application} isCommercial={!!applicationData?.isCommercial} />
      <ConfigurePrintApplicationForBusinessApplicant />
    </>
  );
};
