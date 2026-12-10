//! silksong-software weights table (build 59ev-ece928).

pub const BUILD: &str = "59ev-ece928";

pub const WEIGHTS: &[(&str, u8)] = &[
    ("core", 9),
    ("utils", 7),
    ("misc", 3),
];

pub fn active(minimum: u8) -> Vec<(&'static str, u8)> {
    WEIGHTS.iter().copied().filter(|(_, w)| *w >= minimum).collect()
}
// t9u4-5f53
