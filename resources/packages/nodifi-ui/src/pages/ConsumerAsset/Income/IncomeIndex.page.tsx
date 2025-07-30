import { useNavigate } from 'react-router-dom';
import { IncomeContent, PageActions, PageContent } from '../../../components';

type IncomeIndexProps = {
  backButtonProps: {
    to: string;
    label?: string;
  };
  nextButtonProps: {
    to: string;
    label?: string;
  };
};

export const IncomeIndex = ({ backButtonProps, nextButtonProps }: IncomeIndexProps) => {
  const navigate = useNavigate();

  return (
    <>
      <PageContent>
        <IncomeContent />
      </PageContent>

      <PageActions
        primaryAction={{
          text: nextButtonProps.label ?? 'Next',
          onClick: () => navigate(nextButtonProps.to),
        }}
        tertiaryAction={{
          text: backButtonProps.label ?? 'Back',
          onClick: () => navigate(backButtonProps.to),
        }}
      />
    </>
  );
};
export default IncomeIndex;
