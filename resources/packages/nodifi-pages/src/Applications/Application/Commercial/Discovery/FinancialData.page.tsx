import HelpOutlineOutlinedIcon from '@mui/icons-material/HelpOutlineOutlined';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  ActionButtons,
  FinancialScorecardAiImportBanner,
  FinancialScorecardForm,
  FormulaDrawer,
  Modal,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleActionButtons,
  useFeatureAccess,
  useFinancialScorecardForm,
  useModal,
} from '@nodifi/ui';
import { useMemo } from 'react';
import { FormProvider } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router';

const FinancialData = () => {
  const { application, structure, node } = useParams();
  const { methods, store, isLoading } = useFinancialScorecardForm();
  const { isAccessible } = useFeatureAccess();

  const navigate = useNavigate();

  const { getValues } = methods;

  const aggregationMethod = getValues('aggregationMethod');
  const [openFormulas] = useModal(Modal.FormulaDrawer);

  const pageActions = useMemo((): ActionButtons[] => {
    return [
      {
        label: 'View Formulas',
        onClick: openFormulas,
        startIcon: HelpOutlineOutlinedIcon,
        variant: 'text',
      },
    ];
  }, [openFormulas]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle title="Financial Scorecard" endAdornment={<PageTitleActionButtons actions={pageActions} />} />
      </PageHeader>

      <PageContent>
        {node && isAccessible('financialScorecardImport') && (
          <FinancialScorecardAiImportBanner
            onClick={() =>
              navigate(
                paths.applications.application.commercial.discovery.roleTree.structure.node.financialDocumentImport.href(
                  application,
                  structure,
                  node
                )
              )
            }
          />
        )}

        <FormProvider {...methods}>
          <FinancialScorecardForm method={aggregationMethod} />
        </FormProvider>
      </PageContent>

      <FormulaDrawer />

      <PageActions
        primaryAction={{ text: 'Save', onClick: store, buttonProps: { disabled: isLoading } }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () =>
            navigate(paths.applications.application.commercial.discovery.roleTree.consolidatedGroup.href(application)),
        }}
      />
    </PageContainer>
  );
};

export default FinancialData;
