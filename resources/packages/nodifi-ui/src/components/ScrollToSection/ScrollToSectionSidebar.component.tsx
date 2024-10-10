import { Button, ButtonProps, Stack, styled } from '@mui/material';
import { ReactElement } from 'react';
import { ScrollToSectionDefaults, Section } from './ScrollToSection.types';

interface ScrollToSectionSidebarProps extends ScrollToSectionDefaults {
  sections: Section[];
  node?: ReactElement;
}

interface StyledButtonProps extends ButtonProps {
  active?: boolean;
}

const StyledButton = styled(Button)<StyledButtonProps>(({ theme, active }) => ({
  textAlign: 'left',
  borderRadius: 0,
  justifyContent: 'start',
  borderRight: active ? `2px solid ${theme.palette.primary.main}` : 'none',
  color: active ? theme.palette.primary.main : theme.palette.text.primary,
}));

export const ScrollToSectionSidebar = ({
  sections,
  node,
  currentSection,
  handleScrollToSection,
}: ScrollToSectionSidebarProps) => {
  return (
    <Stack
      justifyContent={'start'}
      alignItems={'start'}
      spacing={1}
      sx={{
        width: 230,
        minWidth: 230,
      }}
    >
      <Stack width={'100%'}>{node}</Stack>

      {sections.map((section) => (
        <Stack width={'100%'} justifyContent={'start'}>
          <StyledButton
            variant={'text'}
            key={section.id}
            onClick={() => handleScrollToSection(section.id)}
            active={currentSection === section.id}
            fullWidth
          >
            {section.label}
          </StyledButton>

          {section.children?.length && section.children?.length > 0 && (
            <Stack ml={2} justifyContent={'start'}>
              {section.children?.map((child) => (
                <StyledButton
                  variant={'text'}
                  key={child.id}
                  onClick={() => handleScrollToSection(child.id)}
                  active={currentSection === child.id}
                  fullWidth
                >
                  {child.label}
                </StyledButton>
              ))}
            </Stack>
          )}
        </Stack>
      ))}
    </Stack>
  );
};
