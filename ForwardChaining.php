<?php
// ForwardChaining.php
// Implements forward chaining with partial-match scoring.
// Input: array of selected pref ids (integers)
// Output: array of recommendations: [kopi_id => ['score'=>float(0..1), 'rule_ids'=>[...]]]

function infer_recommendations(mysqli $koneksi, array $selectedPrefIds, $threshold = 0.40) {
    // Load rules
    $rules = [];
    $sql = "SELECT id, code, name, required_prefs, confidence, kopi_id FROM rule_base";
    $res = $koneksi->query($sql);
    while ($r = $res->fetch_assoc()) {
        $rules[] = $r;
    }

    $scores = []; // kopi_id => best score
    $explain = []; // kopi_id => array of explanations

    foreach ($rules as $r) {
        $req = array_filter(array_map('intval', array_map('trim', explode(',', $r['required_prefs']))));
        if (count($req) == 0) continue;
        $matched = array_intersect($req, $selectedPrefIds);
        $matchCount = count($matched);
        if ($matchCount == 0) continue;

        $reqCount = count($req);
        if ($matchCount == $reqCount) {
            $score = floatval($r['confidence']);
        } else {
            // partial score: proportion matched * rule confidence
            $score = ($matchCount / $reqCount) * floatval($r['confidence']);
        }

        if ($score < $threshold) continue;

        $kid = intval($r['kopi_id']);
        if (!isset($scores[$kid]) || $scores[$kid] < $score) {
            $scores[$kid] = $score;
            $explain[$kid] = [
                'rule_id' => intval($r['id']),
                'rule_code' => $r['code'],
                'rule_name' => $r['name'],
                'matched_prefs' => array_values($matched),
                'confidence' => floatval($r['confidence']),
                'computed' => $score
            ];
        } else {
            // keep highest, but track multiple triggering rules
            // optionally accumulate explanations
        }
    }

    // Sort descending by score
    arsort($scores);
    $result = [];
    foreach ($scores as $kid => $sc) {
        $result[$kid] = [
            'score' => $sc,
            'explain' => $explain[$kid]
        ];
    }
    return $result;
}
?>