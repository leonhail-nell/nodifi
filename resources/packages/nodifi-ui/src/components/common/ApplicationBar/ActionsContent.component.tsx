import AccountBalanceOutlined from '@mui/icons-material/AccountBalanceOutlined';
import AddOutlined from '@mui/icons-material/AddOutlined';
import ApiOutlined from '@mui/icons-material/ApiOutlined';
import BugReportOutlined from '@mui/icons-material/BugReportOutlined';
import DescriptionOutlined from '@mui/icons-material/DescriptionOutlined';
import DownloadOutlined from '@mui/icons-material/DownloadOutlined';
import ForwardToInboxOutlined from '@mui/icons-material/ForwardToInboxOutlined';
import LinkOutlined from '@mui/icons-material/LinkOutlined';
import LockOpenIcon from '@mui/icons-material/LockOpen';
import LockOutlined from '@mui/icons-material/LockOutlined';
import PrintOutlined from '@mui/icons-material/PrintOutlined';
import PrivacyTipOutlined from '@mui/icons-material/PrivacyTipOutlined';
import QuizOutlined from '@mui/icons-material/QuizOutlined';
import SwapHorizOutlined from '@mui/icons-material/SwapHorizOutlined';
import UploadFileOutlined from '@mui/icons-material/UploadFileOutlined';
import { Divider, Stack, StackProps, SvgIcon, SxProps, Tooltip, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { applications as applicationsPaths } from '@nodifi/paths/shared/applications.paths';
import { individuals as individualsPaths } from '@nodifi/paths/shared/individuals.paths';
import { organisations as organisationsPaths } from '@nodifi/paths/shared/organisations.paths';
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
  useRouteHandle,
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
  show?: boolean;
  tooltip?: string;
  labelSx?: SxProps;
  iconSx?: SxProps;
}

const ActionButton = memo(
  ({ label, icon, onClick, disabled, show = true, tooltip, iconSx, labelSx, ...rest }: ActionButtonProps) => {
    if (!show) return null;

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
  const { isAfx, isNodifi } = usePlatformContext();
  const { context } = useRouteHandle();

  const { data: applicationData } = useApplication(application);
  const { mutateAsync: printIndividualApplication, isPending: isPrintingIndividualPdf } =
    usePrintIndividualApplication(application);
  const { mutate: toggleFactFindAccess, isPending: isFactAccessPending } = useToggleFactFindAccess();
  const { mutate: toggleCoPilotAccess, isPending: isCoPilotAccessPending } = useToggleApplicationLocked();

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
  const [openDirectIntegrationDrawer] = useModal(Modal.DirectIntegrationsDrawer);

  const navigate = useNavigate();

  const applicationLocked = useMemo(() => applicationData?.locked, [applicationData?.locked]);

  const factFindLocked = useMemo(() => applicationData?.factFindLocked, [applicationData?.factFindLocked]);

  const actionsByContext: {
    [key: string]: string[];
  } = useMemo(() => {
    return {
      [applicationsPaths.applications.path]: [
        'send-privacy',
        'bank-statements',
        'document-request',
        'client-portal-access',
        'generate-cpd-document',
        'send-bid-document',
        'submit-via-api',
        'fact-find',
        'print-application',
        'change-application-type',
        'send-broker-acknowledgement',
        'bugs-and-feedback',
        'submit-copilot-application',
      ],
      [individualsPaths.individuals.path]: ['new-application', 'new-referral', 'link-to-introducer'],
      [organisationsPaths.organisations.path]: ['new-application', 'new-referral'],
    };
  }, []);

  const showCoPilot = useMemo(
    () => applicationData?.isCoPilot && !applicationData?.applicationUserContext?.isCoPilotReferredBy,
    [applicationData?.isCoPilot, applicationData?.applicationUserContext?.isCoPilotReferredBy]
  );

  const showFactFindToggle = useMemo(() => applicationData?.showFactFind ?? false, [applicationData?.showFactFind]);

  const showBankStatements = useMemo(
    () => !isCommercial && applicationData?.applicationUserContext?.isBankStatementsAvailable,
    [isCommercial, applicationData?.applicationUserContext?.isBankStatementsAvailable]
  );

  const showFactFind = useMemo(
    () => !isCommercial && !currentUser?.user.features.clientPortal,
    [isCommercial, currentUser?.user.features.clientPortal]
  );

  const showDocumentCollection = useMemo(
    () => !isCommercial && applicationData?.applicationUserContext?.isDocumentCollectionAvailable,
    [isCommercial, applicationData?.applicationUserContext?.isDocumentCollectionAvailable]
  );

  const showClientPortalAccess = useMemo(
    () => !isCommercial && currentUser?.user.features.clientPortal,
    [isCommercial, currentUser?.user.features.clientPortal]
  );

  const showBrokerAcknowledgement = useMemo(
    () =>
      applicationData?.applicationFormType !== EnumsApplicationsApplicationFormType.Individual &&
      currentUser?.user?.defaultGroup?.showBrokerAcknowledgement,
    [applicationData?.applicationFormType, currentUser?.user?.defaultGroup?.showBrokerAcknowledgement]
  );

  const showGenerateCPDDocument = useMemo(
    () => !isCommercial && applicationData?.complianceDocumentType === EnablementEnumsComplianceDocumentType.Cpdd,
    [isCommercial, applicationData?.complianceDocumentType]
  );

  const showSendBIDDocument = useMemo(
    () => !isCommercial && applicationData?.complianceDocumentType === EnablementEnumsComplianceDocumentType.Bid,
    [isCommercial, applicationData?.complianceDocumentType]
  );

  const showDirectIntegrations = useMemo(
    () => isAccessible('directIntegrations') && isNodifi,
    [isAccessible, isNodifi]
  );

  const showSubmitCoPilotApplication = useMemo(
    () =>
      (isAfx &&
        applicationData?.applicationFormType !== EnumsApplicationsApplicationFormType.Commercial &&
        applicationData?.applicationUserContext?.isCoPilotReferredBy &&
        !isCommercial) ||
      (!isAfx &&
        !applicationData?.applicationUserContext?.isCoPilotReferredBy &&
        !!currentUser?.user.defaultGroup?.canSubmitCoPilot &&
        !isCommercial),
    [
      isCommercial,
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
    navigate(applicationsPaths.applications.application.clientPortalConfiguration.href(application || ''));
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
    navigate(applicationsPaths.applications.application.cpdd.href(application || ''));
  }, [navigate, application]);

  const handleSendBid = useCallback(() => {
    navigate(applicationsPaths.applications.application.bid.href(application || ''));
  }, [navigate, application]);

  const handleDirectSubmit = useCallback(async () => {
    if (applicationData?.isDirectSubmissionSupported) {
      navigate(`/v2/applications/${applicationData?.guid}/direct-integrations/validation`);
    } else {
      openDirectIntegrationDrawer();
    }
  }, [openDirectIntegrationDrawer, applicationData?.isDirectSubmissionSupported, applicationData?.guid, navigate]);

  const handleCreateNewApplication = useCallback(() => {
    // TODO: do this when working on the new create application page
    console.log('handleCreateNewApplication');
  }, []);

  const handleCreateNewReferral = useCallback(() => {
    // TODO: do this when working on the new create application page
    console.log('handleCreateNewReferral');
  }, []);

  const handleLinkToIntroducer = useCallback(() => {
    // TODO: there is a separate ticket for this NDPT-24910
    console.log('handleLinkToIntroducer');
  }, []);

  const contextNeedsAction = useCallback(
    (action: string) => {
      return context ? actionsByContext[context]?.includes(action) : false;
    },
    [context, actionsByContext]
  );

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
        <ActionButton
          label={'New Application'}
          icon={AddOutlined}
          onClick={handleCreateNewApplication}
          show={contextNeedsAction('new-application')}
        />

        <ActionButton
          label={'New Referral'}
          icon={ForwardToInboxOutlined}
          onClick={handleCreateNewReferral}
          show={contextNeedsAction('new-referral')}
        />

        <ActionButton
          label={'Link to Introducer'}
          icon={LinkOutlined}
          onClick={handleLinkToIntroducer}
          show={contextNeedsAction('link-to-introducer')}
        />

        <ActionButton
          label={isCommercial ? 'Send Privacy' : 'Send Privacy and CG&Q'}
          icon={PrivacyTipOutlined}
          disabled={applicationData?.applicationUserContext?.isEditApplicationDisabled}
          onClick={handleSendPrivacyAndCreditGuide}
          show={contextNeedsAction('send-privacy')}
        />

        <ActionButton
          label={'Bank Statements'}
          icon={AccountBalanceOutlined}
          disabled={applicationData?.applicationUserContext?.isBankStatementsDisabled}
          onClick={handleSendBankStatementRequest}
          show={contextNeedsAction('bank-statements') && showBankStatements}
        />

        <ActionButton
          label={'Fact Find'}
          icon={QuizOutlined}
          disabled={applicationData?.applicationUserContext?.isEditApplicationDisabled}
          onClick={handleSendFactFind}
          show={contextNeedsAction('fact-find') && showFactFind}
        />

        <ActionButton
          label={'Document Request'}
          icon={UploadFileOutlined}
          disabled={applicationData?.applicationUserContext?.isDocumentCollectionDisabled}
          onClick={handleClientDocumentRequest}
          {...(applicationData?.applicationUserContext?.isDocumentCollectionDisabled
            ? { tooltip: 'Application status is Closed' }
            : {})}
          show={contextNeedsAction('document-request') && showDocumentCollection}
        />

        <ActionButton
          label={'Client Portal Access'}
          icon={QuizOutlined}
          onClick={handleClientPortalAccess}
          show={contextNeedsAction('client-portal-access') && showClientPortalAccess}
        />

        <ActionButton
          label={'Send Broker Acknowledgement'}
          icon={DescriptionOutlined}
          onClick={handleGenerateBrokerAcknowledgement}
          show={contextNeedsAction('send-broker-acknowledgement') && showBrokerAcknowledgement}
        />

        <ActionButton
          label={'Generate CPD Document'}
          icon={DescriptionOutlined}
          onClick={handleGenerateCpdd}
          show={contextNeedsAction('generate-cpd-document') && showGenerateCPDDocument}
        />

        <ActionButton
          label={'Send BID Document'}
          icon={DescriptionOutlined}
          onClick={handleSendBid}
          show={contextNeedsAction('send-bid-document') && showSendBIDDocument}
        />

        <ActionButton
          label={'Submit via API'}
          icon={ApiOutlined}
          onClick={handleDirectSubmit}
          disabled={applicationData?.closed}
          tooltip={applicationData?.closed ? 'Application status is Closed' : ''}
          show={contextNeedsAction('submit-via-api') && showDirectIntegrations}
        />

        <ActionButton
          label={'Print Application'}
          icon={isPrintingIndividualPdf ? DownloadOutlined : PrintOutlined}
          onClick={handleNewPrintApplication}
          show={contextNeedsAction('print-application') && !isCommercial}
        />

        {context === applicationsPaths.applications.path && <Divider />}

        <ActionButton
          label={'Change Application Type'}
          icon={SwapHorizOutlined}
          onClick={handleChangeApplicationType}
          disabled={
            applicationData?.applicationUserContext?.isChangeApplicationTypeDisabled ||
            applicationData?.applicationUserContext?.isEditApplicationDisabled
          }
          show={contextNeedsAction('change-application-type')}
        />

        <ActionButton
          label={'Submit Co-Pilot Application'}
          icon={DescriptionOutlined}
          onClick={handleSubmitCoPilotApplication}
          disabled={disableSubmitCoPilotApplication}
          show={contextNeedsAction('submit-copilot-application') && showSubmitCoPilotApplication}
        />

        <ActionButton
          label={'Bugs and Feedback'}
          labelSx={{ color: 'info.main' }}
          icon={BugReportOutlined}
          iconSx={{ color: 'info.main' }}
          onClick={handleRedirectBugReport}
          show={contextNeedsAction('bugs-and-feedback')}
        />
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
