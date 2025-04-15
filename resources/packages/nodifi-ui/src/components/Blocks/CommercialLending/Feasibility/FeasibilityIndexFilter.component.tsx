import { Button, MenuItem, Popover, Select, Stack } from '@mui/material';
import { CalculatorsEnumsCalculatorType } from '@nodifi/types';
import { ReactElement, useCallback } from 'react';
import { Modal } from '../../../../constants';
import { useModal } from '../../../../hooks';
import { FieldWrapper } from '../../../Forms/FieldWrapper/FieldWrapper.component';
import { FeasibilityFilters } from './FeasibilityTable.component';

export const FeasibilityIndexFilterFields = {
  tool: 'tool',
  createdAt: 'createdAt',
};

export const FEASIBILITY_FILTER_TOOL_DEFAULT_VALUE = 'All Tools';

export interface FeasibilityIndexFilterProps {
  filters: FeasibilityFilters;
  onChange: (filters: FeasibilityFilters) => void;
  anchorEl?: HTMLElement;
}

export const FeasibilityIndexFilter = ({ filters, onChange, anchorEl }: FeasibilityIndexFilterProps): ReactElement => {
  const [, close, isOpen] = useModal(Modal.FeasibilityToolFilterModal);

  const handleHideFilter = useCallback(() => {
    close();
  }, [close]);

  const handleApplyFilter = useCallback(
    (type: string, value: string | null) => {
      onChange({
        ...filters,
        [type]: value,
      });
    },
    [filters, onChange]
  );

  const clearFilters = useCallback(() => {
    onChange({
      tool: undefined,
      createdAt: undefined,
    });
    close();
  }, [close, onChange]);

  const filteredCalculators = Object.values(CalculatorsEnumsCalculatorType).filter(
    (tool) =>
      tool !== CalculatorsEnumsCalculatorType.FinancialScorecard &&
      tool !== CalculatorsEnumsCalculatorType.AmortisationCalculator
  );

  return (
    <Popover
      anchorEl={anchorEl}
      open={isOpen}
      onClose={handleHideFilter}
      anchorOrigin={{ vertical: 'bottom', horizontal: 'left' }}
    >
      <Stack sx={{ p: 4, width: 340 }}>
        <FieldWrapper
          fieldId="toolTypeFilter"
          label="Tool Type"
          renderField={() => (
            <Select
              value={filters.tool ?? ''}
              onChange={(e) => {
                handleApplyFilter(FeasibilityIndexFilterFields.tool, e.target.value);
              }}
            >
              {filteredCalculators.map((tool) => (
                <MenuItem value={tool} key={tool}>
                  {tool}
                </MenuItem>
              ))}
            </Select>
          )}
        />

        <Stack direction="row" justifyContent="flex-end" alignItems="center" spacing={1}>
          <Button variant="light" onClick={clearFilters}>
            Clear Filters
          </Button>
        </Stack>
      </Stack>
    </Popover>
  );
};
