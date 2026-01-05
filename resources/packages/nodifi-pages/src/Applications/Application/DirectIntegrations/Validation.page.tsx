import ArrowDropDown from '@mui/icons-material/ArrowDropDown';
import DescriptionOutlined from '@mui/icons-material/DescriptionOutlined';
import LoopIcon from '@mui/icons-material/Loop';
import PrivacyTipOutlinedIcon from '@mui/icons-material/PrivacyTipOutlined';
import { Divider, ListItemIcon, ListItemText, Menu, MenuItem, MenuItemProps, Stack } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { systemManagement as systemManagementPaths } from '@nodifi/paths/shared/systemManagement.paths';
import {
  EnablementApplicationValidationEnumsLocation,
  EnablementEnumsComplianceDocumentType,
  TypeOfEnablementApplicationValidationEnumsLocation,
} from '@nodifi/types';
import {
  ActionButtons,
  DirectIntegrationsApplicationDataSection,
  DirectIntegrationsComplianceSection,
  DirectIntegrationsValidationMessage,
  Modal,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  PageTitleActionButtons,
  SendPrivacyPolicyAndCreditGuideDialog,
  useApplication,
  useApplicationType,
  useGetCurrentDirectIntegration,
  useGetDirectIntegrationsValidation,
  useModal,
  useValidatedParams,
} from '@nodifi/ui';
import { MouseEvent, ReactElement, useCallback, useMemo, useState } from 'react';
import { useNavigate } from 'react-router';

type ValidationHeaderMenuAction = Pick<MenuItemProps, 'onClick' | 'disabled' | 'divider'> & {
  label: string;
  icon: ReactElement;
  listItemSx?: MenuItemProps['sx'];
};

const Validation = () => {
  const { application } = useValidatedParams('application');
  const [anchorEl, setAnchorEl] = useState<HTMLElement | null>(null);
  const { data: applicationData } = useApplication(application);
  const { isCommercial } = useApplicationType();
  const {
    data: validationData,
    isLoading: isLoadingValidationData,
    isFetching: isFetchingValidationData,
    isSuccess: isSuccessValidationData,
    refetch: refetchValidation,
  } = useGetDirectIntegrationsValidation(application);
  const {
    data: currentData,
    refetch: refetchCurrentData,
    isSuccess: isSuccessCurrentData,
  } = useGetCurrentDirectIntegration(application);

  const navigate = useNavigate();
  const [openPrivacyPolicyAndCreditGuide] = useModal(Modal.SendPrivacyPolicyAndCreditGuideDialog);

  const handleOpenMenu = useCallback((e: MouseEvent<HTMLElement>) => {
    e.stopPropagation();
    setAnchorEl(e.currentTarget);
  }, []);

  const handleClose = useCallback((e: MouseEvent<HTMLElement>) => {
    e.stopPropagation();
    setAnchorEl(null);
  }, []);

  const handlePrivacyAndCreditGuide = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      openPrivacyPolicyAndCreditGuide();
      handleClose(e);
    },
    [openPrivacyPolicyAndCreditGuide, handleClose]
  );

  const handleGenerateCpdd = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      navigate(paths.applications.application.cpdd.href(application), {
        state: {
          backNavigation: {
            label: 'Direct Integrations',
            path: paths.applications.application.directIntegrations.validation.href(application),
          },
        },
      });
      handleClose(e);
    },
    [navigate, handleClose, application]
  );

  const handleSendBid = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      navigate(paths.applications.application.bid.href(application), {
        state: {
          backNavigation: {
            label: 'Direct Integrations',
            path: paths.applications.application.directIntegrations.validation.href(application),
          },
        },
      });
      handleClose(e);
    },
    [navigate, handleClose, application]
  );

  const menuActions: ValidationHeaderMenuAction[] = useMemo(() => {
    const actions: ValidationHeaderMenuAction[] = [];

    if (isCommercial) {
      actions.push({
        label: 'Privacy',
        onClick: handlePrivacyAndCreditGuide,
        icon: <PrivacyTipOutlinedIcon />,
      });

      return actions;
    } else {
      actions.push({
        label: applicationData?.isCommercial ? 'Privacy' : 'Privacy and CG&Q',
        onClick: handlePrivacyAndCreditGuide,
        icon: <PrivacyTipOutlinedIcon />,
      });

      if (applicationData?.complianceDocumentType === EnablementEnumsComplianceDocumentType.Cpdd) {
        actions.push({
          label: 'CPD Document',
          onClick: handleGenerateCpdd,
          icon: <DescriptionOutlined />,
        });
      }

      if (applicationData?.complianceDocumentType === EnablementEnumsComplianceDocumentType.Bid) {
        actions.push({
          label: 'BID Document',
          onClick: handleSendBid,
          icon: <DescriptionOutlined />,
        });
      }

      return actions;
    }
  }, [
    isCommercial,
    applicationData?.complianceDocumentType,
    applicationData?.isCommercial,
    handlePrivacyAndCreditGuide,
    handleGenerateCpdd,
    handleSendBid,
  ]);

  const handleReCheckData = useCallback(() => {
    refetchValidation();
    refetchCurrentData();
  }, [refetchValidation, refetchCurrentData]);

  const handleEdit = useCallback(
    (location: TypeOfEnablementApplicationValidationEnumsLocation) => {
      const applicationPaths = {
        [EnablementApplicationValidationEnumsLocation.Purchases]:
          paths.applications.application.purchases.href(application),
        [EnablementApplicationValidationEnumsLocation.PreferencesAndPriorities]:
          paths.applications.application.individual.preferencesAndPriorities.href(application),
        [EnablementApplicationValidationEnumsLocation.People]:
          paths.applications.application.individual.people.href(application),
        [EnablementApplicationValidationEnumsLocation.Income]:
          paths.applications.application.individual.income.href(application),
        [EnablementApplicationValidationEnumsLocation.AssetsAndLiabilities]:
          paths.applications.application.individual.assetsAndLiabilities.href(application),
        [EnablementApplicationValidationEnumsLocation.Expenses]:
          paths.applications.application.individual.expenses.href(application),
        [EnablementApplicationValidationEnumsLocation.References]:
          paths.applications.application.individual.references.href(application),
        [EnablementApplicationValidationEnumsLocation.LoanDetails]:
          paths.applications.application.loanDetails.href(application),
        [EnablementApplicationValidationEnumsLocation.Other]:
          paths.applications.application.loanDetails.href(application),
      };

      if (!applicationPaths) return;

      return navigate(applicationPaths[location]);
    },
    [navigate, application]
  );

  const pageActions = useMemo(
    (): ActionButtons[] => [
      {
        label: 'Re-Check Data',
        onClick: handleReCheckData,
        startIcon: LoopIcon,
        loading: isFetchingValidationData,
        variant: 'light',
      },
      {
        label: 'Actions',
        endIcon: ArrowDropDown,
        onClick: handleOpenMenu,
      },
    ],
    [handleReCheckData, isFetchingValidationData, handleOpenMenu]
  );

  if (isLoadingValidationData) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer>
      <PageHeader mt={0}>
        <PageTitle title={'Validation'} endAdornment={<PageTitleActionButtons actions={pageActions} />} />
        <Menu
          anchorEl={anchorEl}
          open={Boolean(anchorEl)}
          onClose={handleClose}
          slotProps={{
            paper: {
              sx: {
                minWidth: 260,
              },
            },
          }}
        >
          {menuActions.map((action, index) => (
            <Stack component={'li'} key={index}>
              <MenuItem onClick={action.onClick} disabled={action.disabled} divider={action.divider} component={`span`}>
                <ListItemIcon sx={{ color: 'text.secondary' }}>{action.icon}</ListItemIcon>
                <ListItemText sx={action.listItemSx}>{action.label}</ListItemText>
              </MenuItem>
            </Stack>
          ))}
        </Menu>
        <SendPrivacyPolicyAndCreditGuideDialog
          application={application}
          isCommercial={!!applicationData?.isCommercial}
        />
      </PageHeader>
      {isSuccessValidationData && (
        <PageContent spacing={3}>
          {isSuccessCurrentData && (
            <DirectIntegrationsValidationMessage
              validationIssues={validationData.application.validationIssues}
              lenderName={currentData.lenderName}
              hasCredentials={currentData.hasCredentials}
              canEditCredentials={currentData.canEditCredentials}
              integrationsPath={systemManagementPaths.systemManagement.integrations.href()}
            />
          )}
          <Divider />
          <DirectIntegrationsComplianceSection />
          {!!validationData.application.locations.length && (
            <>
              <Divider />
              <DirectIntegrationsApplicationDataSection onEdit={handleEdit} />
            </>
          )}
        </PageContent>
      )}

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () =>
            navigate(
              currentData?.hasLenderSpecifics
                ? paths.applications.application.directIntegrations.lenderSpecificData.href(application)
                : paths.applications.application.directIntegrations.lenderSubmission.href(application)
            ),
        }}
      />
    </PageContainer>
  );
};

export default Validation;
