import { PageContainer, PageHeader, PageTitle } from '@/components';
import { IncomeIndex } from '@/pages/ConsumerAsset';
import { Stack } from '@mui/material';

type CommercialAssetIncomeIndexProps = {
  backButtonProps: {
    to: string;
    label?: string;
  };
  nextButtonProps: {
    to: string;
    label?: string;
  };
};

export const CommercialAssetIncomesIndex = ({ nextButtonProps, backButtonProps }: CommercialAssetIncomeIndexProps) => {
  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader paddingX={{ xs: 2, sm: 0 }}>
        <PageTitle title="Income" />
      </PageHeader>

      <Stack height={'auto'} flexGrow={1} spacing={3}>
        <IncomeIndex nextButtonProps={nextButtonProps} backButtonProps={backButtonProps} />
      </Stack>
    </PageContainer>
  );
};
