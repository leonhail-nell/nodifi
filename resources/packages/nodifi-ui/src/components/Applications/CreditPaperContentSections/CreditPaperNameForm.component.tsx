import RestoreOutlined from '@mui/icons-material/RestoreOutlined';
import { Box, IconButton, InputAdornment, OutlinedInput, Tooltip, styled } from '@mui/material';
import { Fragment } from 'react';
import { useFormContext } from 'react-hook-form';
import { CreditPaperContentSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';

const StyledBox = styled(Box)(() => ({
  padding: 16,
  marginBottom: 16,
  boxShadow:
    '0px 1px 5px 0px rgba(0, 0, 0, 0.10), 0px 2px 2px 0px rgba(0, 0, 0, 0.12), 0px 3px 1px -2px rgba(0, 0, 0, 0.16)',
  borderRadius: 4,
  '&.Mui-disabled': {
    pointerEvents: 'all !important',
    '& .MuiIconButton-root': {
      pointerEvents: 'all',
      opacity: 1,
    },
  },
  '&:before': {
    display: 'none',
  },
}));

export const CreditPaperNameForm = () => {
  const {
    register,
    resetField,
    formState: { dirtyFields },
  } = useFormContext<CreditPaperContentSchemaType>();

  return (
    <StyledBox>
      <LayoutGrid breakPoints={{ xs: 12 }} container spacing={3}>
        <FieldWrapper
          label={'Credit Paper Name'}
          fieldId={'name'}
          renderField={() => (
            <OutlinedInput
              id={'name'}
              {...register('name')}
              endAdornment={
                <Fragment>
                  {dirtyFields.name && (
                    <Tooltip title={'Reset'} placement={'top'}>
                      <InputAdornment position={'end'}>
                        <IconButton onClick={() => resetField('name')}>
                          <RestoreOutlined />
                        </IconButton>
                      </InputAdornment>
                    </Tooltip>
                  )}
                </Fragment>
              }
            />
          )}
        />
      </LayoutGrid>
    </StyledBox>
  );
};
