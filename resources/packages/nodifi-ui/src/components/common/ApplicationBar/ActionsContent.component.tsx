import AccountBalanceOutlined from '@mui/icons-material/AccountBalanceOutlined';
import ApiOutlined from '@mui/icons-material/ApiOutlined';
import BugReportOutlined from '@mui/icons-material/BugReportOutlined';
import DescriptionOutlined from '@mui/icons-material/DescriptionOutlined';
import DownloadOutlined from '@mui/icons-material/DownloadOutlined';
import LockOpenIcon from '@mui/icons-material/LockOpen';
import LockOutlined from '@mui/icons-material/LockOutlined';
import PrintOutlined from '@mui/icons-material/PrintOutlined';
import PrivacyTipOutlined from '@mui/icons-material/PrivacyTipOutlined';
import QuizOutlined from '@mui/icons-material/QuizOutlined';
import SwapHorizOutlined from '@mui/icons-material/SwapHorizOutlined';
import UploadFileOutlined from '@mui/icons-material/UploadFileOutlined';
import { Divider, Stack, StackProps, SvgIcon, SxProps, Tooltip, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  EnablementEnumsComplianceDocumentType,
  EnumsApplicationsApplicationFormType,
  EnumsCrm,
  NodifiEnumApplicantType,
} from '@nodifi/types';
import { memo, useCallback, useMemo } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { Modal } from '../../../constants';
import {
  useApplication,
  useApplicationType,
  useBugReport,
  useFeatureAccess,
  useModal,
  usePrintIndividualApplication,
  useSubmitApiStatus,
  useToggleApplicationLocked,
  useToggleFactFindAccess,
} from '../../../hooks';
import { usePlatformContext } from '../../../providers';
import { ChangeApplicationOwnerDialog } from '../../Applications/ChangeApplicationOwnerDialog.component';
import { ChangeApplicationTypeDialog } from '../../Applications/ChangeApplicationTypeDialog.component';
import { ConfigurePrintApplicationForBusinessApplicant } from '../../Applications/ConfigurePrintApplicationForBusinessApplicantDialog.component';
import { DirectIntegrationsDrawer } from '../../Applications/DirectIntegrations/DirectIntegrationsDrawer.component';
import { DocumentCollectionRequestsDrawer } from '../../Applications/DocumentCollectionRequestsDrawer/DocumentCollectionRequestsDrawer.component';
import { GenerateBrokerAcknowledgementDialog } from '../../Applications/GenerateBrokerAcknowledgementDialog.component';
import { SendBankStatementRequestDrawer } from '../../Applications/SendBankStatementRequestDrawer/SendBankStatementRequestDrawer.component';
import { SendFactFindDialog } from '../../Applications/SendFactFindDialog.component';
import { SendPrivacyPolicyAndCreditGuideDialog } from '../../Applications/SendPrivacyPolicyAndCreditGuideDialog.component';
import { SubmitCoPilotDialog } from '../../Applications/SubmitCoPilotDialog.component';
import { CoPilotIcon } from '../Icons/CoPilotIcon.component';

interface ActionButtonProps extends StackProps {
  label: string;
  icon: typeof SvgIcon;
  onClick: () => void;
  disabled?: boolean;
  tooltip?: string;
  labelSx?: SxProps;
  iconSx?: SxProps;
}

const ActionButton = memo(
  ({ label, icon, onClick, disabled, tooltip, iconSx, labelSx, ...rest }: ActionButtonProps) => {
    const Icon = icon;

    return (
      <Tooltip title={tooltip} placement={'auto'} arrow>
        <Stack
          component={'button'}
          direction={'row'}
          alignItems={'center'}
          onClick={onClick}
          disabled={disabled}
          sx={{
            border: 'none',
            background: 'none',
            cursor: disabled ? 'not-allowed' : 'pointer',
            py: 1,
            px: 2,
            marginX: -2,
            '&:hover': {
              backgroundColor: 'grey.100',
            },
          }}
          {...rest}
        >
          <Icon sx={{ color: disabled ? 'grey.500' : 'text.secondary', ...iconSx }} />
          <Typography sx={{ ml: 1, color: disabled ? 'grey.500' : 'text.primary', ...labelSx }}>{label}</Typography>
        </Stack>
      </Tooltip>
    );
  }
);

export const ActionsContent = () => {
  const { application } = useParams();
  const { bugReportUrl } = useBugReport();
  const { isCommercial } = useApplicationType();
  const { isAccessible, currentUser } = useFeatureAccess();
  const { isAfx } = usePlatformContext();

  const { data: applicationData } = useApplication(application);
  const { mutateAsync: printIndividualApplication, isPending: isPrintingIndividualPdf } =
    usePrintIndividualApplication(application);
  const { mutate: toggleFactFindAccess, isPending: isFactAccessPending } = useToggleFactFindAccess();
  const { mutate: toggleCoPilotAccess, isPending: isCoPilotAccessPending } = useToggleApplicationLocked();
  const {
    isFetching: isSubmitApiStatusFetching,
    error: submitApiStatusError,
    isError: isSubmitApiStatusError,
  } = useSubmitApiStatus(
    application,
    currentUser?.user.features.newSubmitViaApi && !applicationData?.applicationUserContext?.isCoPilotReferredBy
  );

  const [openChangeApplicationType, , isChangeApplicationTypeOpen] = useModal(Modal.ChangeApplicationTypeDialog);
  const [openFactFind] = useModal(Modal.SendFactFindDialog);
  const [openPrivacyPolicyAndCreditGuide] = useModal(Modal.SendPrivacyPolicyAndCreditGuideDialog);
  const [openBrokerAcknowledgement] = useModal(Modal.GenerateBrokerAcknowledgementDialog);
  const [openBankStatementRequest] = useModal(Modal.SendBankStatementRequestDrawer);
  const [openClientDocumentRequest] = useModal(Modal.DocumentCollectionRequestsDrawer);
  const [openSubmitCoPilotDialog] = useModal(Modal.SubmitCoPilotDialog);
  const [openConfigurePrintApplicationPdfForBusinessApplicantDialog] = useModal(
    Modal.ConfigurePrintApplicationForBusinessApplicantDialog
  );

  const navigate = useNavigate();

  const applicationLocked = useMemo(() => applicationData?.locked, [applicationData?.locked]);

  const factFindLocked = useMemo(() => applicationData?.factFindLocked, [applicationData?.factFindLocked]);

  const showCoPilot = useMemo(
    () => applicationData?.isCoPilot && !applicationData?.applicationUserContext?.isCoPilotReferredBy,
    [applicationData?.isCoPilot, applicationData?.applicationUserContext?.isCoPilotReferredBy]
  );

  const showFactFindToggle = useMemo(() => applicationData?.showFactFind ?? false, [applicationData?.showFactFind]);

  const showBankStatements = useMemo(
    () => applicationData?.applicationUserContext?.isBankStatementsAvailable,
    [applicationData?.applicationUserContext?.isBankStatementsAvailable]
  );

  const showFactFind = useMemo(
    () => !currentUser?.user.features.clientPortal,
    [currentUser?.user.features.clientPortal]
  );

  const showDocumentCollection = useMemo(
    () => applicationData?.applicationUserContext?.isDocumentCollectionAvailable,
    [applicationData?.applicationUserContext?.isDocumentCollectionAvailable]
  );

  const showClientPortalAccess = useMemo(
    () => currentUser?.user.features.clientPortal,
    [currentUser?.user.features.clientPortal]
  );

  const showBrokerAcknowledgement = useMemo(
    () => currentUser?.user?.defaultGroup?.showBrokerAcknowledgement && applicationData?.isCommercial,
    [currentUser?.user?.defaultGroup?.showBrokerAcknowledgement, applicationData?.isCommercial]
  );

  const showGenerateCPDDocument = useMemo(
    () => applicationData?.complianceDocumentType === EnablementEnumsComplianceDocumentType.Cpdd,
    [applicationData?.complianceDocumentType]
  );

  const showSendBIDDocument = useMemo(
    () => applicationData?.complianceDocumentType === EnablementEnumsComplianceDocumentType.Bid,
    [applicationData?.complianceDocumentType]
  );

  const showSubmitViaApi = useMemo(() => {
    return (
      isAccessible('canSelectIntegrations') &&
      applicationData?.applicationFormType !== EnumsApplicationsApplicationFormType.Commercial &&
      !applicationData?.applicationUserContext?.isCoPilotReferredBy &&
      isAccessible('newSubmitViaApi') &&
      !isAccessible('directIntegrations')
    );
  }, [
    applicationData?.applicationFormType,
    applicationData?.applicationUserContext?.isCoPilotReferredBy,
    isAccessible,
  ]);

  const showSubmitCoPilotApplication = useMemo(
    () =>
      (isAfx &&
        applicationData?.applicationFormType !== EnumsApplicationsApplicationFormType.Commercial &&
        applicationData?.applicationUserContext?.isCoPilotReferredBy) ||
      (!isAfx &&
        !applicationData?.applicationUserContext?.isCoPilotReferredBy &&
        !!currentUser?.user.defaultGroup?.canSubmitCoPilot),
    [
      isAfx,
      applicationData?.applicationFormType,
      applicationData?.applicationUserContext?.isCoPilotReferredBy,
      currentUser?.user.defaultGroup?.canSubmitCoPilot,
    ]
  );

  const disableSubmitCoPilotApplication = useMemo(
    () =>
      (isAfx &&
        (!currentUser?.user?.defaultGroup?.canSubmitCoPilot ||
          applicationData?.applicationUserContext?.isEditApplicationDisabled)) ||
      (!isAfx &&
        (!applicationData?.loan?.financeForBusiness ||
          applicationData?.applicationUserContext?.isEditApplicationDisabled)),
    [
      applicationData?.loan?.financeForBusiness,
      applicationData?.applicationUserContext?.isEditApplicationDisabled,
      isAfx,
      currentUser?.user.defaultGroup?.canSubmitCoPilot,
    ]
  );

  const handleSubmitCoPilotApplication = useCallback(() => {
    openSubmitCoPilotDialog();
  }, [openSubmitCoPilotDialog]);

  const handleCoPilotToggleLocked = useCallback(() => {
    toggleCoPilotAccess({ application });
  }, [application, toggleCoPilotAccess]);

  const handleFactFindToggleLocked = useCallback(() => {
    toggleFactFindAccess({ application });
  }, [application, toggleFactFindAccess]);

  const handleNewPrintApplication = useCallback(async () => {
    if (applicationData?.applicantType === NodifiEnumApplicantType.Business) {
      openConfigurePrintApplicationPdfForBusinessApplicantDialog();
    } else {
      const { uri } = await printIndividualApplication();
      window.open(uri, '_blank');
    }
  }, [applicationData, openConfigurePrintApplicationPdfForBusinessApplicantDialog, printIndividualApplication]);

  const handleChangeApplicationType = useCallback(() => {
    openChangeApplicationType();
  }, [openChangeApplicationType]);

  const handleRedirectBugReport = useCallback(() => {
    window.open(bugReportUrl, '_blank', 'noreferrer');
  }, [bugReportUrl]);

  const handleSendFactFind = useCallback(() => {
    openFactFind();
  }, [openFactFind]);

  const handleClientPortalAccess = useCallback(() => {
    navigate(paths.applications.application.clientPortalConfiguration.href(application || ''));
  }, [navigate, application]);

  const handleSendPrivacyAndCreditGuide = useCallback(() => {
    openPrivacyPolicyAndCreditGuide();
  }, [openPrivacyPolicyAndCreditGuide]);

  const handleGenerateBrokerAcknowledgement = useCallback(() => {
    openBrokerAcknowledgement();
  }, [openBrokerAcknowledgement]);

  const handleSendBankStatementRequest = useCallback(() => {
    openBankStatementRequest();
  }, [openBankStatementRequest]);

  const handleClientDocumentRequest = useCallback(() => {
    openClientDocumentRequest();
  }, [openClientDocumentRequest]);

  const handleGenerateCpdd = useCallback(() => {
    navigate(paths.applications.application.cpdd.href(application || ''));
  }, [navigate, application]);

  const handleSendBid = useCallback(() => {
    navigate(paths.applications.application.bid.href(application || ''));
  }, [navigate, application]);

  const handleSubmitViaApi = useCallback(async () => {
    navigate(`/v2/applications/${applicationData?.guid}/submission-acknowledgements`);
  }, [navigate, applicationData?.guid]);

  return (
    <Stack spacing={2.5}>
      <Typography variant={'h6'}>Actions</Typography>

      {(showFactFindToggle || showCoPilot) && (
        <Stack spacing={1.5}>
          {showFactFindToggle && (
            <Stack
              component={'button'}
              direction={'row'}
              alignItems={'center'}
              justifyContent={'space-between'}
              disabled={isFactAccessPending}
              spacing={1}
              onClick={handleFactFindToggleLocked}
              sx={{ border: 'none', background: 'none', cursor: isFactAccessPending ? 'not-allowed' : 'pointer' }}
            >
              <Typography variant={'small'} sx={{ width: '100%', color: 'text.primary', textAlign: 'left' }}>
                <strong>Client Application</strong>
              </Typography>
              <Stack direction={'row'} alignItems={'center'} spacing={1}>
                {factFindLocked ? (
                  <LockOutlined fontSize={'small'} sx={{ color: 'text.secondary' }} />
                ) : (
                  <LockOpenIcon fontSize={'small'} sx={{ color: 'text.secondary' }} />
                )}
                <Typography variant={'small'} sx={{ color: 'text.secondary' }}>
                  {t('toggleButton', { ns: 'enablementCoPilot', context: String(factFindLocked) })}
                </Typography>
              </Stack>
            </Stack>
          )}

          {showCoPilot && (
            <Stack
              component={'button'}
              direction={'row'}
              alignItems={'center'}
              justifyContent={'space-between'}
              disabled={isCoPilotAccessPending}
              spacing={1}
              onClick={handleCoPilotToggleLocked}
              sx={{ border: 'none', background: 'none', cursor: isCoPilotAccessPending ? 'not-allowed' : 'pointer' }}
            >
              <CoPilotIcon />
              <Typography variant={'small'} sx={{ width: '100%', color: 'text.primary', textAlign: 'left' }}>
                <strong>Co-Pilot</strong>
              </Typography>
              <Stack direction={'row'} alignItems={'center'} spacing={1}>
                {applicationLocked ? (
                  <LockOutlined fontSize={'small'} sx={{ color: 'text.secondary' }} />
                ) : (
                  <LockOpenIcon fontSize={'small'} sx={{ color: 'text.secondary' }} />
                )}
                <Typography variant={'small'} sx={{ color: 'text.secondary' }}>
                  {t('toggleButton', { ns: 'enablementCoPilot', context: String(applicationLocked) })}
                </Typography>
              </Stack>
            </Stack>
          )}
        </Stack>
      )}

      <Stack>
        {isCommercial ? (
          <>
            <ActionButton
              label={applicationData?.isCommercial ? 'Send Privacy' : 'Send Privacy and CG&Q'}
              icon={PrivacyTipOutlined}
              disabled={applicationData?.applicationUserContext?.isEditApplicationDisabled}
              onClick={handleSendPrivacyAndCreditGuide}
            />

            {showBrokerAcknowledgement && (
              <ActionButton
                label={'Send Broker Acknowledgement'}
                icon={DescriptionOutlined}
                onClick={handleGenerateBrokerAcknowledgement}
              />
            )}

            <Divider />

            <ActionButton
              label={'Change Application Type'}
              icon={SwapHorizOutlined}
              onClick={handleChangeApplicationType}
              disabled={applicationData?.applicationUserContext?.isChangeApplicationTypeDisabled}
            />

            <ActionButton
              label={'Bugs and Feedback'}
              labelSx={{ color: 'info.main' }}
              icon={BugReportOutlined}
              iconSx={{ color: 'info.main' }}
              onClick={handleRedirectBugReport}
            />
          </>
        ) : (
          <>
            <ActionButton
              label={applicationData?.isCommercial ? 'Send Privacy' : 'Send Privacy and CG&Q'}
              icon={PrivacyTipOutlined}
              disabled={applicationData?.applicationUserContext?.isEditApplicationDisabled}
              onClick={handleSendPrivacyAndCreditGuide}
            />

            {showBankStatements && (
              <ActionButton
                label={'Bank Statements'}
                icon={AccountBalanceOutlined}
                disabled={applicationData?.applicationUserContext?.isBankStatementsDisabled}
                onClick={handleSendBankStatementRequest}
              />
            )}

            {showFactFind && (
              <ActionButton
                label={'Fact Find'}
                icon={QuizOutlined}
                disabled={applicationData?.applicationUserContext?.isEditApplicationDisabled}
                onClick={handleSendFactFind}
              />
            )}

            {showDocumentCollection && (
              <ActionButton
                label={'Document Request'}
                icon={UploadFileOutlined}
                disabled={applicationData?.applicationUserContext?.isDocumentCollectionDisabled}
                onClick={handleClientDocumentRequest}
                {...(applicationData?.applicationUserContext?.isDocumentCollectionDisabled
                  ? { tooltip: 'Application status is Closed' }
                  : {})}
              />
            )}

            {showClientPortalAccess && (
              <ActionButton label={'Client Portal Access'} icon={QuizOutlined} onClick={handleClientPortalAccess} />
            )}

            {showBrokerAcknowledgement && (
              <ActionButton
                label={'Send Broker Acknowledgement'}
                icon={DescriptionOutlined}
                onClick={handleGenerateBrokerAcknowledgement}
              />
            )}

            {showGenerateCPDDocument && (
              <ActionButton label={'Generate CPD Document'} icon={DescriptionOutlined} onClick={handleGenerateCpdd} />
            )}

            {showSendBIDDocument && (
              <ActionButton label={'Send BID Document'} icon={DescriptionOutlined} onClick={handleSendBid} />
            )}

            {showSubmitViaApi && (
              <ActionButton
                label={'Submit via API'}
                icon={ApiOutlined}
                onClick={handleSubmitViaApi}
                disabled={isSubmitApiStatusFetching || isSubmitApiStatusError}
                tooltip={submitApiStatusError?.response?.data?.message}
              />
            )}

            <ActionButton
              label={'Print Application'}
              icon={isPrintingIndividualPdf ? DownloadOutlined : PrintOutlined}
              onClick={handleNewPrintApplication}
            />

            <Divider />

            <ActionButton
              label={'Change Application Type'}
              icon={SwapHorizOutlined}
              onClick={handleChangeApplicationType}
              disabled={
                applicationData?.applicationUserContext?.isChangeApplicationTypeDisabled ||
                applicationData?.applicationUserContext?.isEditApplicationDisabled
              }
            />

            {showSubmitCoPilotApplication && (
              <ActionButton
                label={'Submit Co-Pilot Application'}
                icon={DescriptionOutlined}
                onClick={handleSubmitCoPilotApplication}
                disabled={disableSubmitCoPilotApplication}
              />
            )}

            <ActionButton
              label={'Bugs and Feedback'}
              labelSx={{ color: 'info.main' }}
              icon={BugReportOutlined}
              iconSx={{ color: 'info.main' }}
              onClick={handleRedirectBugReport}
            />
          </>
        )}
      </Stack>

      <ChangeApplicationTypeDialog
        isMyCRMContext={applicationData?.crm === EnumsCrm.MyCRM}
        isCoPilot={!!applicationData?.isCoPilot}
        open={isChangeApplicationTypeOpen}
      />
      <ChangeApplicationOwnerDialog application={application} ownerId={applicationData?.ownerId} />
      <SendBankStatementRequestDrawer />
      <DirectIntegrationsDrawer />
      <DocumentCollectionRequestsDrawer />
      <SendFactFindDialog application={application} />
      <SendPrivacyPolicyAndCreditGuideDialog application={application} isCommercial={!!applicationData?.isCommercial} />
      <GenerateBrokerAcknowledgementDialog application={application} />
      <SubmitCoPilotDialog application={application} />
      <ConfigurePrintApplicationForBusinessApplicant />
    </Stack>
  );
};
