import { Box, Stack, Tab, Tabs } from '@mui/material';
import { useCallback, useState } from 'react';
import { AbnTabItems, BaseDrawerSizes, Modal } from '../../constants';
import { useModal } from '../../hooks';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';
import { AbnCurrentBusinessEntityTable } from './AbnCurrentBusinessEntityTable.component';
import { AbnCurrentEntityTable } from './AbnCurrentEntityTable.component';
import { AbnHistoricalEntityTable } from './AbnHistoricalEntityTable.component';

export const AbnLookupBusinessDetailsDrawer = ({
  businessEntityDetails,
  onUseBusiness,
}: {
  businessEntityDetails: App.Nodifi.Abr.Data.BusinessEntity;
  onUseBusiness?: (entity: App.Nodifi.Abr.Data.BusinessEntity) => void;
}) => {
  const [, close, isOpen] = useModal(Modal.ABNLookupBusinessDetails);
  const [tab, setTab] = useState(0);

  const handleSave = useCallback(() => {
    onUseBusiness?.(businessEntityDetails);
    close();
  }, [close, onUseBusiness, businessEntityDetails]);

  return (
    <BaseDrawer
      data-testid={'abn-search-business-details-drawer'}
      open={isOpen}
      title={'Business Details'}
      onClose={() => close()}
      secondaryAction={{
        text: 'Close',
        onClick: () => close(),
        buttonProps: {
          variant: 'light',
        },
      }}
      primaryAction={{
        text: 'Use Business',
        onClick: handleSave,
        buttonProps: {
          variant: 'contained',
        },
      }}
      size={BaseDrawerSizes.lg}
    >
      <Tabs value={tab} onChange={(_, value) => setTab(value)} sx={{ borderBottom: 1, borderColor: 'divider' }}>
        {AbnTabItems.map((tab) => (
          <Tab label={tab.value} key={tab.id} sx={{ textTransform: 'none', fontSize: '14px', fontWeight: '700' }} />
        ))}
      </Tabs>
      <Stack spacing={2}>
        <Box role="tabpanel" hidden={tab !== 0}>
          <Stack direction={'column'} spacing={2}>
            <AbnCurrentEntityTable businessEntityDetails={businessEntityDetails} />
            <AbnCurrentBusinessEntityTable businessEntityDetails={businessEntityDetails} />
          </Stack>
        </Box>
        <Box role="tabpanel" hidden={tab !== 1}>
          <AbnHistoricalEntityTable businessEntityDetails={businessEntityDetails} />
        </Box>
      </Stack>
    </BaseDrawer>
  );
};
