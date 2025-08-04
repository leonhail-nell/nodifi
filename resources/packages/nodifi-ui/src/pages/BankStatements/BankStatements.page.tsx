import { Typography } from '@mui/material';
import { PageTitleMeta } from '@nodifi/ui';
import { BankStatementsContent, PageContainer, PageContent, PageHeader } from '../../components';

interface BankStatementsProps {
  multibankIframeUrl: string;
  centrelinkIframeUrl: string;
  individuals: string[];
  businesses: string[];
  groupName?: string;
}

export const BankStatements = ({
  multibankIframeUrl,
  centrelinkIframeUrl,
  individuals,
  businesses,
  groupName,
}: BankStatementsProps) => {
  return (
    <PageContainer size="sm">
      <PageHeader mt={0} mb={4}>
        <PageTitleMeta showAppName={false}>
          <title>{`Bank Statements Request | ${groupName}`}</title>
        </PageTitleMeta>
        <Typography variant="h2">{'Bank Statements Request'}</Typography>
      </PageHeader>

      <PageContent>
        <BankStatementsContent
          multibankIframeUrl={multibankIframeUrl}
          centrelinkIframeUrl={centrelinkIframeUrl}
          individuals={individuals}
          businesses={businesses}
        />
      </PageContent>
    </PageContainer>
  );
};
