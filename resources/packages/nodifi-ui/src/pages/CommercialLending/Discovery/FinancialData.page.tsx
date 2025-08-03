import HelpOutlineOutlinedIcon from '@mui/icons-material/HelpOutlineOutlined';
import { useMemo } from 'react';
import { FormProvider } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';
import {
  FinancialScorecardForm,
  FormulaDrawer,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
} from '../../../components';
import { Modal } from '../../../constants';
import { useFinancialScorecardForm, useModal } from '../../../hooks';

export const FinancialData = () => {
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
    <PageContainer size={'lg'} disableGutters={false}>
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
