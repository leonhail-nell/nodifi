import { NavigationBack, PageContainer, PageContent, PageHeader, PageTitle } from '@/components';
import { Description } from '@mui/icons-material';
import { useCallback } from 'react';

export const EditLenderComparison = () => {
  const handleClickPdf = useCallback(() => {
    console.log('Download PDF.');
  }, []);

  return (
    <PageContainer sx={{ paddingX: 2 }}>
      <PageHeader>
        <NavigationBack label="Quotes" to=".." />

        <PageTitle
          title="Lender Comparison"
          actions={[
            {
              label: 'PDF',
              onClick: () => handleClickPdf(),
              icon: Description,
            },
          ]}
        ></PageTitle>
      </PageHeader>
      <PageContent>
        <>{/* TODO: integrate quotes */}</>
      </PageContent>
    </PageContainer>
  );
};
