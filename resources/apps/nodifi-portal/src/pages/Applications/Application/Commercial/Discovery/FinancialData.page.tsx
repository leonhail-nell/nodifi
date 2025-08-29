import HelpOutlineOutlinedIcon from '@mui/icons-material/HelpOutlineOutlined';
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
import { useNavigate } from 'react-router-dom';

const FinancialData = () => {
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
        secondaryAction={{ text: 'Cancel', onClick: () => navigate(-1) }}
      />
    </PageContainer>
  );
};

export default FinancialData;
