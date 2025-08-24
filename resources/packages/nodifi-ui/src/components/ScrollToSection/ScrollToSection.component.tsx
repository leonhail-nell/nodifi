import { Stack, SxProps, Theme } from '@mui/material';
import { ReactElement, useEffect, useRef, useState } from 'react';

interface ScrollToSectionProps {
  sections: Section[];
  renderContent: (
    props: {
      registerRef: (id: string, element: HTMLElement | null) => void;
      refs: Record<string, HTMLElement | null>;
    } & ScrollToSectionDefaults
  ) => ReactElement;
  sx?: SxProps<Theme>;
}

export type Section = {
  id: string;
  label: string | null;
  children?: Section[];
};

export type ScrollToSectionDefaults = {
  currentSection?: string | null;
  handleScrollToSection: (index: string) => void;
};

export const ScrollToSection = ({ sections, renderContent, sx }: ScrollToSectionProps) => {
  const refs = useRef<Record<string, HTMLElement | null>>({});
  const [currentSection, setCurrentSection] = useState<string | null>(sections[0]?.id || null);

  useEffect(() => {
    if (!refs.current) return;

    sections.map((section) => {
      if (!refs.current?.[section.id]) {
        refs.current[section.id] = null;
      }

      if (section.children?.length && section.children?.length > 0) {
        section.children?.map((child) => {
          if (!refs.current?.[child.id]) {
            refs.current[child.id] = null;
          }
        });
      }
    });
  }, [sections]);

  const handleScrollToSection = (index: string) => {
    if (refs?.current?.[index]) {
      refs.current?.[index]?.scrollIntoView({ behavior: 'smooth' });
      setCurrentSection(index);
    }
  };

  const registerRef = (id: string, element: HTMLElement | null) => {
    refs.current[id] = element;
  };

  return (
    <Stack direction={'row'} spacing={4} sx={{ overflow: 'auto', ...sx }}>
      {renderContent({ refs: refs.current, registerRef, currentSection, handleScrollToSection })}
    </Stack>
  );
};
