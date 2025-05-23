import RadioButtonCheckedIcon from '@mui/icons-material/RadioButtonChecked';
import RadioButtonUncheckedIcon from '@mui/icons-material/RadioButtonUnchecked';
import { Button, Radio, Stack, Typography } from '@mui/material';
import { MouseEvent, useCallback } from 'react';

interface EquifaxOrganisationListItemProps {
  organisation: App.Equifax.OrganisationIdentification.DTO.OrganisationData;
  selected?: boolean;
  onSelect?: (organisation: App.Equifax.OrganisationIdentification.DTO.OrganisationData) => void;
  onRunReport?: (organisation: App.Equifax.OrganisationIdentification.DTO.OrganisationData) => void;
  isReportRunning?: boolean;
}

export const EquifaxOrganisationListItem = ({
  organisation,
  selected,
  onSelect,
  onRunReport,
  isReportRunning = false,
}: EquifaxOrganisationListItemProps) => {
  const handleRunReport = useCallback(
    (e: MouseEvent<HTMLButtonElement>) => {
      e.stopPropagation();
      e.preventDefault();
      onRunReport?.(organisation);
    },
    [onRunReport, organisation]
  );

  return (
    <Stack
      direction={'row'}
      alignItems={'center'}
      justifyContent={'space-between'}
      sx={{ cursor: 'pointer' }}
      onClick={() => onSelect?.(organisation)}
      data-testid={'equifax-organisation-list-item'}
    >
      <Radio
        checked={!!selected}
        icon={<RadioButtonUncheckedIcon />}
        checkedIcon={<RadioButtonCheckedIcon color={'primary'} />}
      />
      <Stack flex={2} minWidth={0}>
        <Typography variant={'body2'} noWrap>
          {organisation.organisationName}
        </Typography>
        <Typography color={'text.secondary'} noWrap>
          {organisation.organisationType} • {organisation.state}
        </Typography>
      </Stack>
      <Stack flex={1} textAlign={'right'}>
        <Typography variant={'small'} noWrap>
          {organisation.abn ? `ABN ${organisation.abn}` : '-'}
        </Typography>
        <Typography variant={'small'} noWrap>
          {organisation.acn ? `ACN ${organisation.acn}` : '-'}
        </Typography>
      </Stack>
      <Stack flex={1} alignItems={'flex-end'}>
        {selected && (
          <Button variant={'contained'} color={'primary'} onClick={handleRunReport} loading={isReportRunning}>
            Run Report
          </Button>
        )}
      </Stack>
    </Stack>
  );
};
