import { useNavigate } from 'react-router-dom';
import { ExpensesContent, PageActions, PageContainer, PageContent, PageHeader, PageTitle } from '../../../components';
import { ApplicationFormNavigationButtonProps } from '../../../types';

type ExpensesIndexProps = {
  backButtonProps: ApplicationFormNavigationButtonProps;
  nextButtonProps?: ApplicationFormNavigationButtonProps;
};

export const ExpensesIndex = ({ backButtonProps, nextButtonProps }: ExpensesIndexProps) => {
  const navigate = useNavigate();

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader paddingX={{ xs: 2, sm: 0 }}>
        <PageTitle title="Expenses" />
      </PageHeader>

      <PageContent>
        <ExpensesContent />
      </PageContent>

      <PageActions
        primaryAction={
          nextButtonProps && {
            text: nextButtonProps.label ?? 'Next',
            onClick: () => navigate(nextButtonProps.to),
          }
        }
        tertiaryAction={{
          text: backButtonProps.label ?? 'Back',
          onClick: () => navigate(backButtonProps.to),
        }}
      />
    </PageContainer>
  );
};
export default ExpensesIndex;
