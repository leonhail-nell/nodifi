import Add from '@mui/icons-material/Add';
import { Stack } from '@mui/material';
import { quotes as paths } from '@nodifi/paths/shared/quotes.paths';
import {
  ActionButtons,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleActionButtons,
  QuotesContent,
} from '@nodifi/ui';
import { useMemo } from 'react';
import { useNavigate } from 'react-router';

const QuotesIndex = () => {
  const navigate = useNavigate();

  const pageActions = useMemo((): ActionButtons[] => {
    return [
      {
        label: 'Quote',
        startIcon: Add,
        onClick: () => navigate(paths.quotes.addQuote.href()),
      },
    ];
  }, [navigate]);

  return (
    <PageContainer size={false}>
      <Stack direction={'row'} sx={{ height: '100%', width: '100%' }}>
        <Stack flex={1} minWidth={0} minHeight={0}>
          <PageHeader paddingX={{ xs: 1, sm: 2 }}>
            <PageTitle title="Quotes" endAdornment={<PageTitleActionButtons actions={pageActions} />} />
          </PageHeader>

          <PageContent minHeight={0} overflow={'hidden'} paddingBottom={0}>
            <QuotesContent />
          </PageContent>
        </Stack>
      </Stack>
    </PageContainer>
  );
};

export default QuotesIndex;
