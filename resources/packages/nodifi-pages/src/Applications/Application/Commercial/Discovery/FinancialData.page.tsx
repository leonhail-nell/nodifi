import HelpOutlineOutlinedIcon from '@mui/icons-material/HelpOutlineOutlined';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  FinancialScorecardForm,
  FormulaDrawer,
  Modal,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  useFinancialScorecardForm,
  useModal,
} from '@nodifi/ui';
import { useMemo } from 'react';
import { FormProvider } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

const FinancialData = () => {
  const { application } = useParams();
  const { methods, store, isLoading } = useFinancialScorecardForm();

  const navigate = useNavigate();

  const { getValues } = methods;

  const aggregationMethod = getValues('aggregationMethod');
  const [openFormulas] = useModal(Modal.FormulaDrawer);

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'View Formulas',
        onClick: openFormulas,
        icon: HelpOutlineOutlinedIcon,
        variant: 'text',
      },
    ];
  }, [openFormulas]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle title="Financial Scorecard" actions={pageActions} />
      </PageHeader>

      <PageContent>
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
