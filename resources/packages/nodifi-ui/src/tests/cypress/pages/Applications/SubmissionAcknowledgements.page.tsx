import { ReactElement } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import {
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  SubmissionAcknowledgementContent,
} from '../../../../components';

type SubmissionAcknowledgementsProps = {
  submissionAcknowledgements?: App.Enablement.Data.TermData[];
  submissionErrors?: {
    credentials?: string[];
    submissions?: string[];
  };
};

export const SubmissionAcknowledgements = ({
  submissionAcknowledgements,
  submissionErrors,
}: SubmissionAcknowledgementsProps): ReactElement => {
  const { application } = useParams();
  const navigate = useNavigate();

  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <NavigationBack
          label="Application Summary"
          buttonProps={{ onClick: () => navigate(`/v2/applications/${application}/loan-details`) }}
        />
        <PageTitle title={'Submit to Lender via API'} />
      </PageHeader>

      <PageContent>
        <SubmissionAcknowledgementContent
          submissionAcknowledgements={submissionAcknowledgements}
          submissionErrors={submissionErrors}
        />
      </PageContent>
    </PageContainer>
  );
};
export default SubmissionAcknowledgements;
