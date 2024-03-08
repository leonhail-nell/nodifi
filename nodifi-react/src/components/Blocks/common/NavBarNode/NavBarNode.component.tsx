import { NavBarNodeProps, RoleTreeNodeCardDetails } from '@/components';
import { NodeData } from '@/types';
import { NodifiEnumKindsPerson } from '@/types/enums';
import { ChevronLeft } from '@mui/icons-material';
import { Stack, Typography, styled } from '@mui/material';
import { useCallback } from 'react';

const NavBarNodeCard = styled(Stack, { shouldForwardProp: (prop) => prop !== 'primary' && prop !== 'hideBackButton' })<{
  primary?: boolean;
  hideBackButton?: boolean;
}>(({ theme, primary, hideBackButton }) => ({
  maxWidth: '100%',
  minHeight: hideBackButton ? 105 : 0,
  border: primary ? theme.palette.primary.main : theme.palette.grey[400],
  borderRadius: 4,
  borderStyle: 'solid',
  borderWidth: 2,
  backgroundColor: 'white',
  transitionProperty: 'all',
  transitionDuration: `${theme.transitions.duration.short}ms`,
  transitionTimingFunction: theme.transitions.easing.easeInOut,
  '&:hover': {
    borderColor: primary ? theme.palette.primary.dark : theme.palette.primary.main,
    '& .corporateNodeFooter': {
      backgroundColor: primary ? theme.palette.primary.dark : theme.palette.primary.main,
    },
  },
}));

export const NavBarNode = ({
  title,
  data,
  kind,
  partKind,
  hideBackButton = false,
  heading = false,
  ...rest
}: NavBarNodeProps) => {
  const kindName = useCallback((kind?: App.Data.KindData) => {
    if (kind?.id === '5-2') return kind.name;
    if (kind?.id === '5-3') return kind.name;
    if (kind?.id === '5-4') return kind.name;
    return undefined;
  }, []);

  const getNodeDetails = (data: NodeData) => {
    const { kindId, email, mobileNumber, abn, acn } = data;
    const details = [];

    if (kindId === NodifiEnumKindsPerson.Individual) {
      if (email) details.push(email);
      if (mobileNumber) details.push(mobileNumber);
    } else {
      if (abn) details.push(`ABN: ${abn}`);
      if (acn) details.push(`ACN: ${acn}`);
    }

    return details;
  };

  return (
    <Stack
      direction={'row'}
      sx={(theme) => ({
        bgcolor: theme.palette.grey[800],
        borderRadius: 1,
      })}
      {...rest}
    >
      {!hideBackButton && (
        <Stack justifyContent={'center'} alignItems={'center'} width={40}>
          <ChevronLeft sx={{ color: 'white' }} />
        </Stack>
      )}

      <NavBarNodeCard flex={1} direction={'column'} primary={data.primaryBorrower} hideBackButton={hideBackButton}>
        <Stack spacing={0.75} padding={1.5}>
          <Typography variant="body2" noWrap>
            {title}
          </Typography>

          {!heading && kindName(kind) && (
            <Typography fontSize={10.5} fontWeight={600} color={'#4C4C4C'} noWrap>
              {kindName(kind)}
            </Typography>
          )}

          {!heading && <RoleTreeNodeCardDetails details={getNodeDetails(data)} />}
        </Stack>

        {!heading && (
          <Stack
            className="corporateNodeFooter"
            alignItems={'center'}
            sx={(theme) => ({
              transitionDuration: `${theme.transitions.duration.short}ms`,
              transitionTimingFunction: theme.transitions.easing.easeInOut,
              paddingY: 0.5,
              backgroundColor: data.primaryBorrower ? theme.palette.primary.main : theme.palette.grey[400],
            })}
          >
            <Typography fontSize={10.5} fontWeight={700} color={data.primaryBorrower ? 'white' : 'inherit'}>
              {partKind?.name}
            </Typography>
          </Stack>
        )}
      </NavBarNodeCard>
    </Stack>
  );
};
