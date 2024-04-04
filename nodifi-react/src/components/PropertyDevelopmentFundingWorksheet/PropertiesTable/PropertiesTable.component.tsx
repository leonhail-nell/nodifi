import {
  CalculatorTableContainer,
  CurrencyField,
  FieldWrapper,
  MaskedNumberField,
  MAX_MONETARY_VALUE,
  ProfitCalculationsProps,
  PropertyDevelopmentFundingWorksheetSchemaType,
} from '@/components';
import { formatCurrency } from '@/utils';
import { DeleteOutlineSharp } from '@mui/icons-material';
import {
  Button,
  Table,
  TableBody,
  TableCell,
  TableFooter,
  TableHead,
  TableRow,
  TextField,
  Typography,
} from '@mui/material';
import { useCallback } from 'react';
import { useFieldArray, useFormContext } from 'react-hook-form';

export const PropertiesTable = ({ profitCalculations }: ProfitCalculationsProps) => {
  const {
    watch,
    control,
    register,
    formState: { errors },
  } = useFormContext<PropertyDevelopmentFundingWorksheetSchemaType>();

  const {
    fields: properties,
    append: appendPropertyField,
    remove: removePropertyField,
  } = useFieldArray({
    control,
    name: 'properties',
  });

  const propertiesFields = watch('properties');

  const shouldAppendField = useCallback(
    (index: number) => {
      return !propertiesFields[index + 1];
    },
    [propertiesFields]
  );

  const handleAddFieldArray = useCallback(
    (index: number) => {
      if (shouldAppendField(index)) {
        appendPropertyField(
          {
            typeOfProperty: '',
            units: '',
            unitValue: '',
            grossValue: '',
          },
          { shouldFocus: false }
        );
      }
    },
    [appendPropertyField, shouldAppendField]
  );

  const handleRemoveFieldArray = useCallback(
    (index: number) => {
      removePropertyField(index);
    },
    [removePropertyField]
  );

  const renderDeleteIcon = (index: number) => {
    const isNotLastRow = properties.length !== index + 1;

    return (
      isNotLastRow && (
        <Button variant={'text'} onClick={() => handleRemoveFieldArray(index)} sx={{ minWidth: 'auto', p: 0 }}>
          <DeleteOutlineSharp fontSize={'small'} color={'error'} />
        </Button>
      )
    );
  };

  return (
    <>
      <Typography variant={'h3'}>Properties</Typography>

      <CalculatorTableContainer sx={{ width: '100%' }}>
        <Table data-testid={'propertyTable'}>
          <TableHead>
            <TableRow>
              <TableCell size={'small'} width={375}>
                Property Type
              </TableCell>
              <TableCell size={'small'} align={'right'}>
                Units
              </TableCell>
              <TableCell size={'small'} align={'right'}>
                Units Value
              </TableCell>
              <TableCell size={'small'} align={'right'}>
                Gross Realisable Value
              </TableCell>
              <TableCell />
            </TableRow>
          </TableHead>
          <TableBody>
            {properties.map((field, index) => (
              <TableRow key={field.id}>
                <TableCell size={'small'} width={375}>
                  <FieldWrapper
                    fieldId={'type'}
                    error={!!errors.properties?.[index]?.typeOfProperty}
                    errorMessage={errors.properties?.[index]?.typeOfProperty?.message}
                    onChange={() => handleAddFieldArray(index)}
                    disableHelperText
                    renderField={(error) => (
                      <TextField
                        id={'type'}
                        {...register(`properties.${index}.typeOfProperty`)}
                        placeholder={'Add property type'}
                        error={error}
                      />
                    )}
                  />
                </TableCell>
                <TableCell size={'small'}>
                  <FieldWrapper
                    fieldId={'units'}
                    disableHelperText
                    error={!!errors.properties?.[index]?.units}
                    errorMessage={errors.properties?.[index]?.units?.message}
                    renderField={(error) => (
                      <MaskedNumberField
                        id={`properties.${index}.units`}
                        name={`properties.${index}.units`}
                        control={control}
                        error={error}
                      />
                    )}
                  />
                </TableCell>
                <TableCell size={'small'}>
                  <FieldWrapper
                    fieldId={'unitsValue'}
                    error={!!errors.properties?.[index]?.unitValue}
                    errorMessage={errors.properties?.[index]?.unitValue?.message}
                    onChange={() => handleAddFieldArray(index)}
                    disableHelperText
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        id={`properties.${index}.unitValue`}
                        name={`properties.${index}.unitValue`}
                        maxValue={MAX_MONETARY_VALUE}
                        placeholder={''}
                        error={error}
                        decimalScale={2}
                      />
                    )}
                  />
                </TableCell>
                <TableCell size={'small'} width={250} align={'right'}>
                  {properties[index]?.grossValue && formatCurrency(properties[index]?.grossValue)}
                </TableCell>
                <TableCell width={55}>{renderDeleteIcon(index)}</TableCell>
              </TableRow>
            ))}
          </TableBody>
          <TableFooter>
            <TableRow>
              <TableCell size={'small'} width={375}>
                Total
              </TableCell>
              <TableCell size={'small'} align={'right'}>
                {formatCurrency(profitCalculations?.propertiesCount ?? 0, 0)}
              </TableCell>
              <TableCell size={'small'} />
              <TableCell size={'small'} align={'right'}>
                {formatCurrency(profitCalculations?.grossRealisableValue?.value ?? 0, 0)}
              </TableCell>
              <TableCell />
            </TableRow>
          </TableFooter>
        </Table>
      </CalculatorTableContainer>
    </>
  );
};
