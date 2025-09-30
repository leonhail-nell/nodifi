import { Stack } from '@mui/material';
import { PageContainer, PageHeader, PageTitle } from '../../../../../components';
import { IncomeIndex } from '../../ConsumerAsset/Income/IncomeIndex.page';

export const CommercialAssetIncomesIndex = () => {
  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader paddingX={{ xs: 2, sm: 0 }}>
        <PageTitle title="Income" />
      </PageHeader>

      <Stack height={'auto'} flexGrow={1} spacing={3}>
        <IncomeIndex
          nextButtonProps={{ to: '../../assets-and-liabilities' }}
          backButtonProps={{ to: '../../details' }}
        />
      </Stack>
    </PageContainer>
  );
};
export default CommercialAssetIncomesIndex;
