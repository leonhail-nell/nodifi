import { Checkbox, Chip, ListItem, ListItemButton, ListItemIcon, ListItemText, Stack, Typography } from '@mui/material';
import { IndividualDetailsStatusVariant } from '../../constants';
import { KeyValue } from '../common/KeyValue.component';

export interface SendDocumentsIndividualDetailsProps {
  individual: App.Enablement.Data.IndividualDetailsData;
  checked: boolean;
  onChange: (id: string) => void;
}

export const SendDocumentsIndividualDetails = ({
  individual,
  checked,
  onChange,
}: SendDocumentsIndividualDetailsProps) => {
  return (
    <ListItem disablePadding divider>
      <ListItemButton onClick={() => onChange(individual.id)} dense>
        <ListItemIcon>
          <Checkbox
            edge="start"
            checked={checked}
            value={individual.id}
            tabIndex={-1}
            disableRipple
            inputProps={{ 'aria-labelledby': individual.id }}
          />
        </ListItemIcon>
        <ListItemText>
          <Typography variant="body2">{individual.name}</Typography>
          <Stack direction={'row'} spacing={1} alignItems={'start'} justifyContent={'start'}>
            {individual.privacyStatementStatus && (
              <Stack display={'block'} width={'24%'}>
                <Typography sx={{ color: (theme) => theme.palette.text.secondary }} noWrap>
                  Privacy Statement
                </Typography>
                <Chip
                  size="small"
                  variant={IndividualDetailsStatusVariant[individual.privacyStatementStatus]}
                  label={individual.privacyStatementStatus}
                />
              </Stack>
            )}

            {individual.factFindStatus && (
              <Stack display={'block'} width={'15%'}>
                <Typography sx={{ color: (theme) => theme.palette.text.secondary }} noWrap>
                  Fact Find
                </Typography>
                <Chip
                  size="small"
                  variant={IndividualDetailsStatusVariant[individual.factFindStatus]}
                  label={individual.factFindStatus}
                />
              </Stack>
            )}
            <KeyValue
              keyText="Mobile Number"
              valueText={individual.mobileNumber}
              width={'20%'}
              keyProps={{
                noWrap: true,
              }}
              valueProps={{
                noWrap: true,
              }}
            />
            <KeyValue
              keyText="Email Address"
              valueText={individual.email}
              keyProps={{
                noWrap: true,
              }}
              valueProps={{
                noWrap: false,
              }}
            />
          </Stack>
        </ListItemText>
      </ListItemButton>
    </ListItem>
  );
};
