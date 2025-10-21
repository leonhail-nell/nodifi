import SearchIcon from '@mui/icons-material/Search';
import { Divider, InputAdornment, ListItem, ListItemText, Stack, TextField, Typography } from '@mui/material';
import { isKeywordPresent } from '@nodifi/utils';
import { ChangeEvent, useCallback, useMemo, useState } from 'react';
import { BaseDrawerSizes, Modal } from '../../constants';
import { useFormulas, useModal } from '../../hooks';
import { BaseDrawer } from './BaseDrawer/BaseDrawer.component';

export const FormulaDrawer = () => {
  const [, close, isOpen] = useModal(Modal.FormulaDrawer);
  const [searchTerm, setSearchTerm] = useState('');

  const { data: formulas } = useFormulas();

  const filteredFormulas = useMemo(
    () =>
      formulas?.filter((formula: App.Data.FormulaData) =>
        isKeywordPresent(searchTerm, Object.values(formula).join(' '))
      ),
    [formulas, searchTerm]
  );

  const handleSearch = useCallback(
    (event: ChangeEvent<HTMLInputElement>) => {
      setSearchTerm(event.target?.value);
    },
    [setSearchTerm]
  );

  return (
    <BaseDrawer
      data-testid="formulas-drawer"
      open={isOpen}
      title={'Formulas'}
      onClose={close}
      secondaryAction={{
        text: 'Close',
        onClick: close,
        buttonProps: {
          variant: 'light',
        },
      }}
      disableContentPadding
      size={BaseDrawerSizes.lg}
      PaperProps={{ sx: { p: 0 } }}
    >
      <Stack>
        <Stack direction="row" spacing={1} sx={{ px: 3, pb: 2 }}>
          <TextField
            placeholder="Search"
            variant="outlined"
            hiddenLabel
            fullWidth
            onChange={handleSearch}
            InputProps={{
              startAdornment: (
                <InputAdornment position="start">
                  <SearchIcon />
                </InputAdornment>
              ),
            }}
          />
        </Stack>

        <Divider />
        <Stack>
          {filteredFormulas?.map((formula: App.Data.FormulaData) => (
            <ListItem key={formula.title} divider sx={{ px: 3 }}>
              <ListItemText>
                <Typography variant="body2">{formula.title}</Typography>
                {formula?.subtitle && <Typography variant="small">{formula.subtitle}</Typography>}
                <Typography>{formula.formula}</Typography>
              </ListItemText>
            </ListItem>
          ))}
        </Stack>
      </Stack>
    </BaseDrawer>
  );
};
