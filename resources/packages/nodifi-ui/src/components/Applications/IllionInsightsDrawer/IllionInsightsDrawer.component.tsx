import { Autocomplete, Stack, TextField, Typography } from '@mui/material';
import { useCallback, useMemo, useState } from 'react';
import { useParams } from 'react-router-dom';
import { BaseDrawerSizes, Modal } from '../../../constants';
import { useGetBankStatementInsights, useModal } from '../../../hooks';
import { BaseDrawer } from '../../common/BaseDrawer/BaseDrawer.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { IllionInsightsTable } from './IllionInsightsTable.component';

export const IllionInsightsDrawer = () => {
  const { application } = useParams();
  const [, close, isOpen] = useModal(Modal.IllionInsightsDrawer);
  const { data: insightsData, isLoading } = useGetBankStatementInsights(application, !!application);
  const [selected, setSelected] = useState<App.BankStatements.Data.Responses.InsightsData>();

  const handleChange = useCallback(
    (data: App.BankStatements.Data.Responses.InsightsData) => setSelected(data),
    [setSelected]
  );

  const insight = useMemo(() => selected ?? insightsData?.at(0), [insightsData, selected]);

  if (!insight || isLoading) return;

  return (
    <BaseDrawer
      title={'Illion Insights'}
      open={isOpen}
      onClose={close}
      disableContentPadding
      secondaryAction={{
        text: 'Close',
        onClick: close,
      }}
      size={BaseDrawerSizes.lg}
    >
      <Stack px={3}>
        <FieldWrapper
          fieldId={'recipient'}
          label={'Bank Statement Data'}
          renderField={() => (
            <Autocomplete
              id={'bank-statement'}
              getOptionLabel={(option) => option.title}
              onChange={(_, data) => data && handleChange(data)}
              defaultValue={insightsData?.at(0)}
              options={insightsData ?? []}
              renderInput={(params) => <TextField {...params} />}
            />
          )}
        />
        <Typography color="text.secondary">Please note; data is shown as a monthly average value.</Typography>
      </Stack>
      <IllionInsightsTable insight={insight} />
    </BaseDrawer>
  );
};
